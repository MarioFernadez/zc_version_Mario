<?php

namespace App\Services;

use App\Models\Product;
use App\Models\Wishlist;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;

class WishlistService
{
    /**
     * Retorna los IDs de productos en favoritos del usuario (BD si está logueado, sesión si es invitado).
     *
     * @return array<int>
     */
    public static function getIds(): array
    {
        if (Auth::check() && self::tableReady()) {
            self::syncSessionIntoDatabase(Auth::id());

            return Wishlist::where('user_id', Auth::id())
                ->pluck('product_id')
                ->map(fn ($id) => (int) $id)
                ->all();
        }

        return array_values(array_map('intval', session()->get('wishlist', [])));
    }

    /**
     * Alterna un producto en favoritos y retorna la nueva lista de IDs.
     *
     * @return array<int>
     */
    public static function toggle(int $productId): array
    {
        if (Auth::check() && self::tableReady()) {
            $userId = Auth::id();
            $existing = Wishlist::where('user_id', $userId)
                ->where('product_id', $productId)
                ->first();

            if ($existing) {
                $existing->delete();
            } elseif (Product::whereKey($productId)->exists()) {
                Wishlist::firstOrCreate([
                    'user_id' => $userId,
                    'product_id' => $productId,
                ]);
            }

            return self::getIds();
        }

        $wishlist = self::getIds();
        if (in_array($productId, $wishlist, true)) {
            $wishlist = array_values(array_diff($wishlist, [$productId]));
        } else {
            $wishlist[] = $productId;
        }

        session()->put('wishlist', $wishlist);

        return $wishlist;
    }

    public static function count(): int
    {
        if (Auth::check() && self::tableReady()) {
            return Wishlist::where('user_id', Auth::id())->count();
        }

        return count(session()->get('wishlist', []));
    }

    /**
     * Migra transparentemente favoritos guardados en sesión de invitado hacia la BD al autenticarse.
     */
    private static function syncSessionIntoDatabase(int $userId): void
    {
        $sessionIds = array_values(array_filter(array_map('intval', session()->get('wishlist', []))));
        if (empty($sessionIds)) {
            return;
        }

        $validIds = Product::whereIn('id', $sessionIds)->pluck('id');
        foreach ($validIds as $pid) {
            Wishlist::firstOrCreate([
                'user_id' => $userId,
                'product_id' => $pid,
            ]);
        }

        session()->forget('wishlist');
    }

    private static function tableReady(): bool
    {
        static $ready = null;
        if ($ready === null) {
            $ready = Schema::hasTable('wishlists');
        }
        return $ready;
    }
}
