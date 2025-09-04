<?php

namespace App\Http\Controllers;


use App\Models\Product;
use App\Models\Sale;
use App\Models\SaleItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SaleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Sale::with(['user', 'saleItems.product'])
            ->orderBy('sale_date', 'desc');

        $start = $request->input('start_date');
        $end = $request->input('end_date');
        if ($start && $end) {
            $query->whereBetween('sale_date', [
                \Carbon\Carbon::parse($start)->startOfDay(),
                \Carbon\Carbon::parse($end)->endOfDay(),
            ]);
        }

        $sales = $query->paginate(20)->withQueryString();

        return view('sales.index', compact('sales', 'start', 'end'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $products = Product::where('is_active', true)->orderBy('name')->get();

        return view('sales.create', compact('products'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|integer|min:1',
            'payment_method' => 'nullable|in:dinheiro,cartao,pix|required_if:status,pago',
            'card_type' => 'nullable|in:credito,debito|required_if:payment_method,cartao',
            'is_community_member' => 'nullable|boolean',
            'status' => 'nullable|in:pago,devendo',
        ]);

        try {
            DB::beginTransaction();

            $totalAmount = 0;
            foreach ($request->items as $item) {
                $product = Product::find($item['product_id']);
                $totalAmount += $product->price * $item['quantity'];
            }

            $isCommunityMember = (bool) $request->boolean('is_community_member');

            if ($isCommunityMember) {
                $totalAmount = round($totalAmount * 0.7, 2);
            }

            $status = $request->input('status', 'pago');
            $paymentMethod = $status === 'pago' ? $request->input('payment_method') : null;
            $cardType = ($status === 'pago' && $request->input('payment_method') === 'cartao')
                ? $request->input('card_type')
                : null;

            $sale = Sale::create([
                'sale_date' => now(),
                'total_amount' => $totalAmount,
                'payment_method' => $paymentMethod,
                'card_type' => $cardType,
                'is_community_member' => $isCommunityMember,
                'status' => $status,
                'user_id' => 1, // Usuário padrão do sistema
            ]);

            foreach ($request->items as $item) {
                $product = Product::find($item['product_id']);
                SaleItem::create([
                    'sale_id' => $sale->id,
                    'product_id' => $item['product_id'],
                    'quantity' => $item['quantity'],
                    'unit_price' => $product->price,
                    'subtotal' => $product->price * $item['quantity'],
                ]);
            }

            DB::commit();

            return redirect()->route('sales.index')
                ->with('success', 'Venda registrada com sucesso!');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Erro ao registrar venda: ' . $e->getMessage());
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Sale $sale)
    {
        $sale->load(['user', 'saleItems.product']);
        return view('sales.show', compact('sale'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Sale $sale)
    {
        return redirect()->route('sales.index')
            ->with('error', 'Não é possível editar vendas já registradas!');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Sale $sale)
    {
        return redirect()->route('sales.index')
            ->with('error', 'Não é possível editar vendas já registradas!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Sale $sale)
    {
        try {
            DB::beginTransaction();

            // Exclui itens da venda explicitamente (além do onDelete('cascade')) para garantir integridade
            $sale->saleItems()->delete();

            // Exclui a venda
            $sale->delete();

            DB::commit();

            return redirect()->route('sales.index')
                ->with('success', 'Venda excluída com sucesso!');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->route('sales.index')
                ->with('error', 'Erro ao excluir venda');
        }
    }

    /**
     * Mark a devendo sale as paid.
     */
    public function pay(Request $request, Sale $sale)
    {
        if ($sale->status === 'pago') {
            return redirect()->route('sales.index')->with('info', 'Esta venda já está marcada como paga.');
        }

        $request->validate([
            'payment_method' => 'required|in:dinheiro,cartao,pix',
            'card_type' => 'nullable|in:credito,debito|required_if:payment_method,cartao',
        ]);

        try {
            DB::beginTransaction();

            $sale->update([
                'status' => 'pago',
                'payment_method' => $request->input('payment_method'),
                'card_type' => $request->input('payment_method') === 'cartao' ? $request->input('card_type') : null,
            ]);

            DB::commit();
            return redirect()->route('sales.index')->with('success', 'Venda marcada como paga com sucesso.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Não foi possível marcar como paga.');
        }
    }
}
