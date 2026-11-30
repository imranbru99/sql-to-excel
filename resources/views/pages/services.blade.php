@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">BladeSqlBench centers on SQL to Excel: workspace, batch queue, presets, exports, analytics, and guided support.</p>
        <div class="grid-3">
            @foreach([
                ['sql-to-excel-workspace','SQL to Excel Workspace','https://images.unsplash.com/photo-1519389950473-47ba0277781c?auto=format&fit=crop&w=1200&q=80'],
                ['sql-to-excel-batch','Batch Queue','https://images.unsplash.com/photo-1517245386807-bb43f82c933d?auto=format&fit=crop&w=1200&q=80'],
                ['sql-to-excel-presets','Presets Library','https://images.unsplash.com/photo-1498050100216-a7fbfcfd8c1e?auto=format&fit=crop&w=1200&q=80'],
                ['sql-to-excel-export','Export Center','https://images.unsplash.com/photo-1519389950473-47ba0277781c?auto=format&fit=crop&w=1600&q=80'],
                ['sql-to-excel-analytics','Usage Analytics','https://images.unsplash.com/photo-1531482615713-2afd69097998?auto=format&fit=crop&w=1400&q=80'],
                ['sql-to-excel-support','Guided Support','https://images.unsplash.com/photo-1559136555-9303baea8ebd?auto=format&fit=crop&w=1400&q=80'],
            ] as [$slug,$title,$img])
                <a class="service-tile" href="{{ route('services.show', $slug) }}">
                    <img src="{{ $img }}" alt="{{ $title }}">
                    <div class="pad"><h3>{{ $title }}</h3></div>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endsection
