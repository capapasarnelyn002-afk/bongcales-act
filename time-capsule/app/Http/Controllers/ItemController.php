<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;

class ItemController extends Controller
{
    /**
     * Unified data source for both index and show methods.
     */
    private function getVaultItems()
    {
        return collect([
            ['id' => 1, 'name' => 'The Neon Genesis', 'description' => 'A data-shard from a future that never happened, glowing with soft cyan light.', 'year' => 2077],
            ['id' => 2, 'name' => 'Pre-Internet Echo', 'description' => 'A dusty box of floppy disks, flannel shirts, and the smell of old paper.', 'year' => 1994],
            ['id' => 3, 'name' => 'The Rosetta Stone v2.0', 'description' => 'Encrypted messages intended for an alien civilization, etched in synthetic diamond.', 'year' => 2999],
            ['id' => 4, 'name' => 'Victorian Steam-Core', 'description' => 'A brass cylinder smelling of coal and ambition, still humming slightly.', 'year' => 1885],
            ['id' => 5, 'name' => 'The Voyager Ghost', 'description' => 'A golden record containing the sounds of a lonely planet and a map to nowhere.', 'year' => 1977],
            ['id' => 6, 'name' => 'Silicon Valley Relic', 'description' => 'A prototype neural link... it looks suspiciously like a vintage toaster.', 'year' => 2010],
            ['id' => 7, 'name' => 'Renaissance Sketchbook', 'description' => 'Leaked designs for a flying machine that actually looks aerodynamically sound.', 'year' => 1505],
            ['id' => 8, 'name' => 'The Great Reset Button', 'description' => 'A mysterious mechanical trigger found in the ruins of an old server farm.', 'year' => 2020],
            ['id' => 9, 'name' => 'Mars Colony Manifesto', 'description' => 'The handwritten diary of the first botanist to successfully grow life on red soil.', 'year' => 2035],
            ['id' => 10, 'name' => 'Quantum Paradox', 'description' => 'An empty box that feels incredibly heavy until the moment you look inside.', 'year' => 0],
            ['id' => 11, 'name' => 'The Last Broadcast', 'description' => 'A faded radio transmitter broadcasting a message from the past, eternally repeating.', 'year' => 2045],
            ['id' => 12, 'name' => 'Titanium Dream', 'description' => 'A mirror-like sculpture made of solid titanium that reflects alternate timelines.', 'year' => 2150],
            ['id' => 13, 'name' => 'Atlantis Map', 'description' => 'A delicate parchment detailing the ancient city of Atlantis, drawn by unknown explorers.', 'year' => 3500],
            ['id' => 14, 'name' => 'Lunar Chronometer', 'description' => 'A timepiece designed to synchronize with the lunar cycles, powered by moonstone.', 'year' => 2125],
            ['id' => 15, 'name' => 'Cybernetic Phoenix', 'description' => 'A mechanical bird capable of self-repair, made from biocompatible alloys.', 'year' => 2103],
            ['id' => 16, 'name' => 'Eternal Ember', 'description' => 'A flame that has burned continuously for over 100 years, encased in an indestructible glass orb.', 'year' => 2200],
            ['id' => 17, 'name' => 'The Golden Age Manuscript', 'description' => 'An ancient manuscript depicting the rise and fall of a forgotten golden age.', 'year' => 1300],
            ['id' => 18, 'name' => 'The Infinite Lens', 'description' => 'A lens that allows the user to view multiple dimensions and timelines.', 'year' => 2208],
            ['id' => 19, 'name' => 'Nebula Talisman', 'description' => 'A gemstone embedded with the power of a distant nebula, radiating an otherworldly glow.', 'year' => 2400],
            ['id' => 20, 'name' => 'Holographic Odyssey', 'description' => 'A collection of holographic records documenting humanity’s first interstellar journey.', 'year' => 2305],
        ]);
    }

    public function index(Request $request)
    {
        $search = $request->input('search');
        $all_items = $this->getVaultItems();

        // Search logic
        $filtered = $all_items->when($search, function ($collection, $term) {
            return $collection->filter(function ($item) use ($term) {
                return str_contains(strtolower($item['name']), strtolower($term)) ||
                       str_contains(strtolower($item['description']), strtolower($term));
            });
        });

        // Pagination logic
        $currentPage = $request->input('page', 1);
        $perPage = 5;

        $items = new LengthAwarePaginator(
            $filtered->forPage($currentPage, $perPage)->values(),
            $filtered->count(),
            $perPage,
            $currentPage,
            ['path' => $request->url(), 'query' => $request->query()]
        );

        return view('items.index', compact('items', 'search'));
    }

    public function show($id)
    {
        $item = $this->getVaultItems()->firstWhere('id', (int)$id);

        if (!$item) {
            return redirect('/time')->with('error', 'Item lost in the temporal rift.');
        }

        return view('items.show', compact('item'));
    }
}