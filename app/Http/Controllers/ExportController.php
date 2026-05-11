<?php
namespace App\Http\Controllers;

use App\Models\{Vehicle, Part, Buyer, Selection, LoadingList, Container};
use Illuminate\Http\Request;

class ExportController extends Controller
{
    private function csv(string $filename, array $headers, iterable $rows, callable $map): \Symfony\Component\HttpFoundation\StreamedResponse
    {
        return response()->streamDownload(function () use ($headers, $rows, $map) {
            $out = fopen('php://output', 'w');
            fputcsv($out, $headers);
            foreach ($rows as $row) {
                fputcsv($out, $map($row));
            }
            fclose($out);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    public function vehicles(Request $req)
    {
        $vehicles = Vehicle::with(['buyer', 'activeContainer'])
            ->when($req->search, fn($q, $v) => $q->where(fn($q) => $q
                ->where('vin', 'like', "%$v%")
                ->orWhere('stock_number', 'like', "%$v%")
                ->orWhere('make', 'like', "%$v%")
                ->orWhere('model', 'like', "%$v%")))
            ->when($req->status,   fn($q, $v) => $q->where('status', $v))
            ->when($req->buyer_id, fn($q, $v) => $q->where('buyer_id', $v))
            ->latest()->get();

        return $this->csv('vehicles_' . now()->format('Ymd') . '.csv', [
            'Stock #', 'VIN', 'Year', 'Make', 'Model', 'Trim', 'Color',
            'Fuel Type', 'Transmission', 'Mileage', 'Weight (lbs)',
            'Title Status', 'Title #', 'Purchase Price', 'Purchase Date',
            'Auction', 'Lot #', 'Origin', 'Destination Port',
            'Has Keys', 'Has Title', 'Running', 'Status',
            'Buyer Code', 'Buyer Name', 'Container #',
        ], $vehicles, fn($v) => [
            $v->stock_number, $v->vin, $v->year, $v->make, $v->model, $v->trim, $v->color,
            $v->fuel_type, $v->transmission, $v->mileage, $v->weight_lbs,
            $v->title_status, $v->title_number, $v->purchase_price, $v->purchase_date?->format('Y-m-d'),
            $v->auction_name, $v->auction_lot, $v->origin_location, $v->destination_port,
            $v->has_keys ? 'Yes' : 'No', $v->has_title ? 'Yes' : 'No', $v->is_running ? 'Yes' : 'No',
            $v->status,
            $v->buyer?->buyer_code, $v->buyer?->displayName(),
            $v->activeContainer->first()?->container_number,
        ]);
    }

    public function parts(Request $req)
    {
        $parts = Part::with(['buyer', 'vehicle'])
            ->when($req->search, fn($q, $v) => $q->where(fn($q) => $q
                ->where('name', 'like', "%$v%")
                ->orWhere('part_number', 'like', "%$v%")))
            ->when($req->status, fn($q, $v) => $q->where('status', $v))
            ->latest()->get();

        return $this->csv('parts_' . now()->format('Ymd') . '.csv', [
            'Part #', 'Name', 'Category', 'Condition', 'Quantity',
            'Unit Price', 'Weight (lbs)', 'Origin', 'Status',
            'Buyer Code', 'Buyer Name', 'Vehicle Stock #',
        ], $parts, fn($p) => [
            $p->part_number, $p->name, $p->category, $p->condition, $p->quantity,
            $p->unit_price, $p->weight_lbs, $p->origin_location, $p->status,
            $p->buyer?->buyer_code, $p->buyer?->company_name, $p->vehicle?->stock_number,
        ]);
    }

    public function buyers(Request $req)
    {
        $buyers = Buyer::withCount(['vehicles', 'selections'])
            ->when($req->search, fn($q, $v) => $q->where(fn($q) => $q
                ->where('company_name', 'like', "%$v%")
                ->orWhere('buyer_code', 'like', "%$v%")))
            ->latest()->get();

        return $this->csv('buyers_' . now()->format('Ymd') . '.csv', [
            'Buyer Code', 'Type', 'Company Name', 'Contact Name',
            'Email', 'Phone', 'Country', 'City', 'Address',
            'Tax ID', 'Status', 'Vehicles', 'Selections',
        ], $buyers, fn($b) => [
            $b->buyer_code, $b->type, $b->company_name, $b->contact_name,
            $b->email, $b->phone, $b->country, $b->city, $b->address,
            $b->tax_id, $b->status, $b->vehicles_count, $b->selections_count,
        ]);
    }

    public function selections(Request $req)
    {
        $selections = Selection::with(['buyer', 'creator'])->withCount('vehicles')
            ->when($req->status,   fn($q, $v) => $q->where('status', $v))
            ->when($req->buyer_id, fn($q, $v) => $q->where('buyer_id', $v))
            ->latest()->get();

        return $this->csv('selections_' . now()->format('Ymd') . '.csv', [
            'Selection Code', 'Buyer Code', 'Buyer Name',
            'Vehicles', 'Status', 'Created By',
            'Submitted At', 'Approved At', 'Created At',
        ], $selections, fn($s) => [
            $s->selection_code, $s->buyer?->buyer_code, $s->buyer?->company_name,
            $s->vehicles_count, $s->status, $s->creator?->name,
            $s->submitted_at?->format('Y-m-d'), $s->approved_at?->format('Y-m-d'),
            $s->created_at->format('Y-m-d'),
        ]);
    }

    public function loadingLists(Request $req)
    {
        $lists = LoadingList::with('container')
            ->when($req->status, fn($q, $v) => $q->where('status', $v))
            ->latest()->get();

        return $this->csv('loading_lists_' . now()->format('Ymd') . '.csv', [
            'List #', 'Container #', 'Scheduled Date', 'Status', 'Instructions', 'Created At',
        ], $lists, fn($l) => [
            $l->list_number, $l->container?->container_number,
            $l->scheduled_date?->format('Y-m-d'), $l->status,
            $l->instructions, $l->created_at->format('Y-m-d'),
        ]);
    }

    public function containers(Request $req)
    {
        $containers = Container::withCount('vehicles')
            ->when($req->search, fn($q, $v) => $q->where('container_number', 'like', "%$v%"))
            ->when($req->status, fn($q, $v) => $q->where('status', $v))
            ->latest()->get();

        return $this->csv('containers_' . now()->format('Ymd') . '.csv', [
            'Container #', 'Type', 'Origin Port', 'Destination Port', 'Destination Country',
            'Shipping Line', 'Vessel', 'Voyage #', 'Booking #', 'B/L Number',
            'Gate Cutoff', 'ETD', 'ETA', 'Status',
            'Vehicles Loaded', 'Max Capacity', 'Tracking URL',
        ], $containers, fn($c) => [
            $c->container_number, $c->container_type, $c->origin_port, $c->destination_port, $c->destination_country,
            $c->shipping_line, $c->vessel_name, $c->voyage_number, $c->booking_number, $c->bl_number,
            $c->gate_cutoff?->format('Y-m-d'), $c->etd?->format('Y-m-d'), $c->eta?->format('Y-m-d'),
            $c->status, $c->vehicles_count, $c->max_capacity, $c->tracking_url,
        ]);
    }
}
