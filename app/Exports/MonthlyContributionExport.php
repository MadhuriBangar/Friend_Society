<?php

namespace App\Exports;

use App\Models\Contribution;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Carbon\Carbon;

class MonthlyContributionExport implements FromCollection, WithHeadings
{
    protected $filters;

    public function __construct($filters = [])
    {
        $this->filters = $filters;
    }

    public function collection()
    {
        $query = Contribution::with(['user', 'plan']);

        // Apply filters
        if (!empty($this->filters['plan'])) {
            $query->where('plan_id', $this->filters['plan']);
        }
        if (!empty($this->filters['month'])) {
            $query->where('month', $this->filters['month']);
        }
        if (!empty($this->filters['year'])) {
            $query->where('year', $this->filters['year']);
        }
        if (!empty($this->filters['status'])) {
            $query->where('status', $this->filters['status']);
        }
        if (!empty($this->filters['user'])) {
            $query->whereHas('user', function($q){
                $q->where('name','LIKE', '%' . $this->filters['user'] . '%');
            });
        }

        $contributions = $query->get();

        // Map contributions for export
        return $contributions->map(function($c){
            return [
                'Name' => $c->user->name,
                'Phone' => $c->user->phone,
                'Email' => $c->user->email,
                'Plan' => $c->plan->plan_name,
                'Month-Year' => Carbon::create($c->year, $c->month, 1)->format('F Y'),
                'Amount' => (float) $c->amount,
                'Penalty' => (float) $c->penalty_amount,
                'Monthly Total' => (float) ($c->amount + $c->penalty_amount),
                'Status' => ucfirst($c->status),
                'Due Date' => Carbon::parse($c->due_date)->format('d/m/Y'),
                'Paid Date' => $c->paid_date ? Carbon::parse($c->paid_date)->format('d/m/Y') : '-',
            ];
        });
    }

    public function headings(): array
    {
        return [
            'Name',
            'Phone',
            'Email',
            'Plan',
            'Month-Year',
            'Amount',
            'Penalty',
            'Monthly Total',
            'Status',
            'Due Date',
            'Paid Date'
        ];
    }
}
