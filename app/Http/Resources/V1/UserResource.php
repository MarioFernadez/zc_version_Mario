<?php

namespace App\Http\Resources\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $photoUrl = $this->profile_photo_path
            ? asset('storage/' . ltrim($this->profile_photo_path, '/'))
            : $this->profile_photo_url;

        return [
            'id' => $this->id,
            'name' => $this->name,
            'email' => $this->email,
            'role' => $this->role ?? 'user',
            'email_verified' => ! is_null($this->email_verified_at),
            'email_verified_at' => $this->email_verified_at?->toIso8601String(),
            'profile_photo_url' => $photoUrl,
            'owned_stores_count' => $this->whenCounted('ownedStores'),
            'owned_stores' => $this->whenLoaded('ownedStores', function () {
                return $this->ownedStores->map(fn ($store) => [
                    'id' => $store->id,
                    'name' => $store->name,
                    'slug' => $store->slug,
                    'status' => $store->status,
                    'is_suspended' => (bool) $store->is_suspended,
                    'logo_url' => $store->logo ? asset('storage/' . ltrim($store->logo, '/')) : null,
                ])->values();
            }),
            'created_at' => $this->created_at?->toIso8601String(),
            'updated_at' => $this->updated_at?->toIso8601String(),
        ];
    }
}
