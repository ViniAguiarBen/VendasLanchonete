<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    // Categorias pré-definidas
    private $categories = [
        'Bebidas' => 'Bebidas',
        'Lanches' => 'Lanches',
        'Doces' => 'Doces',
        'Salgados' => 'Salgados',
        'Combos' => 'Combos',
        'Outros' => 'Outros'
    ];

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $products = Product::orderBy('name')->get();
        return view('products.index', compact('products'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = $this->categories;
        return view('products.create', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price_numeric' => 'required|numeric|min:0',
            'category' => 'required|string|in:' . implode(',', array_keys($this->categories)),
        ]);

        $data = $request->all();
        $data['is_active'] = $request->has('is_active');

        // Usar o valor numérico do campo hidden
        $data['price'] = $request->input('price_numeric');

        Product::create($data);

        return redirect()->route('products.index')
            ->with('success', 'Produto criado com sucesso!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Product $product)
    {
        return view('products.show', compact('product'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Product $product)
    {
        $categories = $this->categories;
        return view('products.edit', compact('product', 'categories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Product $product)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price_numeric' => 'required|numeric|min:0',
            'category' => 'required|string|in:' . implode(',', array_keys($this->categories)),
        ]);
        dd($request->all());
        $data = $request->all();
        $data['is_active'] = $request->has('is_active');

        // Usar o valor numérico do campo hidden
        $data['price'] = $request->input('price_numeric');

        $product->update($data);

        return redirect()->route('products.index')
            ->with('success', 'Produto atualizado com sucesso!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Product $product)
    {
        if ($product->saleItems()->count() > 0) {
            return redirect()->route('products.index')
                ->with('error', 'Não é possível excluir um produto que possui vendas!');
        }

        $product->delete();

        return redirect()->route('products.index')
            ->with('success', 'Produto excluído com sucesso!');
    }
}
