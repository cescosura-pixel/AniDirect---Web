<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // One row per transaction step on an order: who did what, when, for how much.
        Schema::create('order_events', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->cascadeOnDelete();
            // The person who acted. Kept (as NULL) even if the account is ever removed.
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('type', 20);                 // placed|accepted|rejected|cancelled|completed
            $table->string('from_status', 20)->nullable();
            $table->string('to_status', 20);
            $table->decimal('amount', 12, 2)->default(0);
            $table->timestamps();

            $table->index(['order_id', 'id']);
        });

        // Give orders that already exist a starting history so their timeline isn't empty.
        $now = now();
        foreach (DB::table('orders')->orderBy('id')->get() as $o) {
            $rows = [[
                'order_id' => $o->id, 'user_id' => $o->buyer_id, 'type' => 'placed', 'from_status' => null,
                'to_status' => 'pending', 'amount' => $o->total, 'created_at' => $o->created_at ?? $now, 'updated_at' => $o->created_at ?? $now,
            ]];
            if ($o->status !== 'pending') {
                $byCoop = in_array($o->status, ['accepted', 'rejected'], true);
                $rows[] = [
                    'order_id' => $o->id, 'user_id' => $byCoop ? $o->coop_id : $o->buyer_id, 'type' => $o->status,
                    'from_status' => $o->status === 'completed' ? 'accepted' : 'pending', 'to_status' => $o->status,
                    'amount' => $o->total, 'created_at' => $o->updated_at ?? $now, 'updated_at' => $o->updated_at ?? $now,
                ];
            }
            DB::table('order_events')->insert($rows);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('order_events');
    }
};
