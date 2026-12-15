<?php

namespace App\Livewire\StoreManager;

use App\Models\Store;
use App\Models\ProductImage;
use Livewire\Component;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Response;

class PriceListManager extends Component
{
    use WithFileUploads;

    public Store $store;
    public $csvFile;
    public $items = [];
    public $headers = ['Nombre', 'Precio', 'Categoría', 'Stock'];
    public $tempImages = []; // Stores temporal uploads index => file

    protected $listeners = ['refreshImages' => '$refresh'];

    public function mount(Store $store)
    {
        // Authorization Check
        if ($store->owner_id !== auth()->id() && auth()->user()->role !== 'admin') {
            abort(403, 'No tienes permiso para gestionar esta tienda.');
        }

        $this->store = $store;
        $this->loadCsv();
    }

    public function loadCsv()
    {
        if ($this->store->price_list_csv_path && Storage::disk('public')->exists($this->store->price_list_csv_path)) {
            $content = Storage::disk('public')->get($this->store->price_list_csv_path);
            $this->parseCsv($content);
        }
    }

    public function parseCsv($content)
    {
        $lines = explode("\n", str_replace("\r", "", $content));
        $this->items = [];
        $headerProcessed = false;

        foreach ($lines as $line) {
            if (empty(trim($line))) continue;
            
            $cols = str_getcsv($line, ";");
            if (count($cols) < 2) $cols = str_getcsv($line, ",");
            
            if (!$headerProcessed) {
                $headerProcessed = true;
                continue;
            }

            $cols = array_pad($cols, 4, '');
            
            $name = $cols[0] ?? '';
            $this->items[] = [
                'name' => $name,
                'price' => $cols[1] ?: '',
                'category' => $cols[2] ?: '',
                'stock' => $cols[3] ?: 0,
                'image_url' => $this->getProductImageUrl($name),
            ];
        }
    }

    public function getProductImageUrl($name)
    {
        if (empty($name)) return null;
        $img = ProductImage::where('store_id', $this->store->id)
            ->where('product_name', $name)
            ->first();
        return $img ? asset('storage/' . $img->image_path) : null;
    }

    public function updatedCsvFile()
    {
        $this->validate([
            'csvFile' => 'mimes:csv,txt|max:1024',
        ]);

        $content = file_get_contents($this->csvFile->getRealPath());
        $this->parseCsv($content);
    }

    public function addItem()
    {
        $this->items[] = ['name' => '', 'price' => '', 'category' => '', 'stock' => 0, 'image_url' => null];
    }

    public function removeItem($index)
    {
        unset($this->items[$index]);
        $this->items = array_values($this->items);
    }

    public function uploadImage($index)
    {
        $this->validate([
            "tempImages.{$index}" => 'image|max:1024',
        ]);

        $item = $this->items[$index];
        if (empty($item['name'])) {
            $this->addError("tempImages.{$index}", "Ingresa un nombre primero.");
            return;
        }

        $path = $this->tempImages[$index]->store('products', 'public');

        ProductImage::updateOrCreate(
            ['store_id' => $this->store->id, 'product_name' => $item['name']],
            ['image_path' => $path]
        );

        $this->items[$index]['image_url'] = asset('storage/' . $path);
        unset($this->tempImages[$index]);
        
        session()->flash('message', 'Imagen guardada.');
    }

    public function removeImage($index)
    {
        $item = $this->items[$index];
        if (empty($item['name'])) return;

        $img = ProductImage::where('store_id', $this->store->id)
            ->where('product_name', $item['name'])
            ->first();

        if ($img) {
            Storage::disk('public')->delete($img->image_path);
            $img->delete();
        }

        $this->items[$index]['image_url'] = null;
    }

    public function save()
    {
        $filename = 'price_lists/' . $this->store->id . '_' . time() . '.csv';
        
        $handle = fopen('php://temp', 'r+');
        fputcsv($handle, $this->headers, ';');
        
        foreach ($this->items as $item) {
            fputcsv($handle, [$item['name'], $item['price'], $item['category'], $item['stock']], ';');
        }
        
        rewind($handle);
        $csvContent = stream_get_contents($handle);
        fclose($handle);

        Storage::disk('public')->put($filename, $csvContent);

        $this->store->update([
            'price_list_csv_path' => $filename
        ]);

        \App\Services\ProductSyncService::sync($this->store);

        session()->flash('message', 'Lista de precios guardada con éxito.');
        return redirect()->route('stores.index');
    }

    public function downloadTxt()
    {
        $content = $this->formatTxt();
        $filename = \Illuminate\Support\Str::slug($this->store->name) . "-precios.txt";
        
        return Response::streamDownload(function () use ($content) {
            echo $content;
        }, $filename);
    }

    private function formatTxt()
    {
        $width = 80;
        $title = mb_strtoupper($this->store->name);
        $line = str_repeat('=', $width);
        
        $out = $line . "\n";
        $out .= str_pad($title, $width, " ", STR_PAD_BOTH) . "\n";
        $out .= $line . "\n\n";
        
        $out .= "IMPORTANTE: Esta lista de precios es informativa y puede estar sujeta a\n";
        $out .= "cambios sin previo aviso. Precios en Guaraníes (PYG).\n\n";
        
        foreach ($this->items as $idx => $item) {
            $num = str_pad($idx + 1, 3, "0", STR_PAD_LEFT) . "...... ";
            $name = $item['name'];
            $price = number_format((float)$item['price'], 0, ',', '.') . " PYG";
            
            $left = $num . $name;
            $dotsCount = $width - mb_strlen($left) - mb_strlen($price);
            $dots = str_repeat('.', max(1, $dotsCount));
            
            $out .= $left . $dots . $price . "\n";
        }
        
        return $out;
    }

    public function render()
    {
        $categories = \App\Models\Product::distinct('category')
            ->whereNotNull('category')
            ->where('category', '!=', '')
            ->pluck('category')
            ->toArray();

        // Ensure common defaults are there if empty
        if (empty($categories)) {
            $categories = ['CELULARES', 'NOTEBOOKS', 'AUDIO', 'TELEVISORES', 'CONSOLAS', 'AURICULARES', 'BELLEZA'];
        }

        return view('livewire.store-manager.price-list-manager', [
            'availableCategories' => $categories
        ])->layout('layouts.app');
    }
}
