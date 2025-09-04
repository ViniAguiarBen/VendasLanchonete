<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $driver = DB::getDriverName();

        if ($driver === 'mysql') {
            DB::statement("ALTER TABLE `sales` MODIFY `payment_method` ENUM('dinheiro','cartao','pix') NULL");
            return;
        }

        if ($driver === 'pgsql') {
            DB::statement('ALTER TABLE sales ALTER COLUMN payment_method DROP NOT NULL');
            return;
        }

        if ($driver === 'sqlite') {
            Schema::create('sales_temp', function (Blueprint $table) {
                $table->id();
                $table->dateTime('sale_date');
                $table->decimal('total_amount', 10, 2);
                $table->enum('payment_method', ['dinheiro', 'cartao', 'pix'])->nullable();
                $table->enum('card_type', ['credito', 'debito'])->nullable();
                $table->foreignId('user_id')->constrained()->onDelete('cascade');
                // Campos adicionados por migrations posteriores ao create original
                if (Schema::hasColumn('sales', 'is_community_member')) {
                    $table->boolean('is_community_member')->default(false);
                }
                if (Schema::hasColumn('sales', 'status')) {
                    $table->enum('status', ['pago', 'devendo'])->default('pago');
                }
                $table->timestamps();
            });

            $columns = [
                'id',
                'sale_date',
                'total_amount',
                'payment_method',
                'card_type',
                'user_id',
            ];
            if (Schema::hasColumn('sales', 'is_community_member')) {
                $columns[] = 'is_community_member';
            }
            if (Schema::hasColumn('sales', 'status')) {
                $columns[] = 'status';
            }
            $columns[] = 'created_at';
            $columns[] = 'updated_at';

            $colsList = implode(', ', $columns);
            DB::statement("INSERT INTO sales_temp ($colsList) SELECT $colsList FROM sales");

            Schema::drop('sales');
            Schema::rename('sales_temp', 'sales');
            return;
        }

        // Fallback: tentar change() quando possível (requer DBAL)
        Schema::table('sales', function (Blueprint $table) {
            try {
                $table->enum('payment_method', ['dinheiro', 'cartao', 'pix'])->nullable()->change();
            } catch (\Throwable $e) {
                // Caso não seja possível, deixar como está sem quebrar a migration em ambientes desconhecidos
            }
        });
    }

    public function down(): void
    {
        $driver = DB::getDriverName();

        if ($driver === 'mysql') {
            // Definir valores nulos como 'dinheiro' antes de tornar NOT NULL novamente
            DB::statement("UPDATE `sales` SET `payment_method`='dinheiro' WHERE `payment_method` IS NULL");
            DB::statement("ALTER TABLE `sales` MODIFY `payment_method` ENUM('dinheiro','cartao','pix') NOT NULL");
            return;
        }

        if ($driver === 'pgsql') {
            DB::statement("UPDATE sales SET payment_method='dinheiro' WHERE payment_method IS NULL");
            DB::statement('ALTER TABLE sales ALTER COLUMN payment_method SET NOT NULL');
            return;
        }

        if ($driver === 'sqlite') {
            // Recriar tabela tornando a coluna NOT NULL novamente
            Schema::create('sales_temp', function (Blueprint $table) {
                $table->id();
                $table->dateTime('sale_date');
                $table->decimal('total_amount', 10, 2);
                $table->enum('payment_method', ['dinheiro', 'cartao', 'pix']);
                $table->enum('card_type', ['credito', 'debito'])->nullable();
                $table->foreignId('user_id')->constrained()->onDelete('cascade');
                if (Schema::hasColumn('sales', 'is_community_member')) {
                    $table->boolean('is_community_member')->default(false);
                }
                if (Schema::hasColumn('sales', 'status')) {
                    $table->enum('status', ['pago', 'devendo'])->default('pago');
                }
                $table->timestamps();
            });

            // Garantir que valores nulos recebam um padrão antes da cópia
            $cols = [
                'id',
                'sale_date',
                'total_amount',
                'payment_method',
                'card_type',
                'user_id',
            ];
            if (Schema::hasColumn('sales', 'is_community_member')) {
                $cols[] = 'is_community_member';
            }
            if (Schema::hasColumn('sales', 'status')) {
                $cols[] = 'status';
            }
            $cols[] = 'created_at';
            $cols[] = 'updated_at';
            $colsList = implode(', ', $cols);

            // Copiar com COALESCE para evitar NULL
            $selectList = str_replace('payment_method', "COALESCE(payment_method, 'dinheiro') AS payment_method", $colsList);
            DB::statement("INSERT INTO sales_temp ($colsList) SELECT $selectList FROM sales");

            Schema::drop('sales');
            Schema::rename('sales_temp', 'sales');
            return;
        }

        // Fallback
        Schema::table('sales', function (Blueprint $table) {
            try {
                $table->enum('payment_method', ['dinheiro', 'cartao', 'pix'])->nullable(false)->change();
            } catch (\Throwable $e) {
                // noop
            }
        });
    }
};
