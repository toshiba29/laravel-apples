@extends('apples')

@section('title', 'Список задач')

@section('content')
@push('styles')
    {{-- Стили только для этой страницы --}}
    <link href="{{ asset('css/apple.css') }}" rel="stylesheet">
@endpush

@push('scripts')
    <script src="{{ asset('js/apple.js') }}" defer></script>
@endpush
<div>
    <h1>Яблоки</h1>

    <p>
        <form action="{{ route('apples.create') }}" method="POST" class="d-inline">
            @csrf
            <button type="submit" class="btn btn-success">Найти яблоки на дереве</button>
        </form>
        <form action="{{ route('apples.fall') }}" method="POST" class="d-inline">
            @csrf
            <button type="submit" class="btn btn-success">Потрясти дерево</button>
        </form>
        <form action="{{ route('apples.delete') }}" method="POST" class="d-inline">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger">Убрать испорченные яблоки</button>
        </form>
    </p>

    @if ($apples->count() > 0)
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Цвет</th>
                    <th>Состояние</th>
                    <th>Съедено</th>
                    <th>Дата созревания</th>
                    <th>Дата падения</th>
                    <th>Откусить</th>
                    <th>Сорвать</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($apples as $apple)
                    <tr>
                        <td>{{ $apple->id }}</td>
                        <td style="background-color: {{ $apple->color }}">{{ $apple->color }}</td>
                        <td>    
                            <span id="condition_{{ $apple->id }}">{{ $apple->checkIfBedText($apple->id) }}</span>
                        </td>
                        <td><span id="eatPercent_{{ $apple->id }}">{{ number_format($apple->eat_percent, 2) }} %</span></td>
                        <td>{{$apple->grow_up->diffForHumans()}}</td>
                        <td><span id="fall_{{ $apple->id }}">{{$apple->fall === null ? 'Не упало' : $apple->fall->diffForHumans()}}</span></td>   
                        <td><input type="number" min="0" max="100" value="0"  id="biteOff_{{ $apple->id }}" class="eatPercent" data-id="{{ $apple->id }}"></td>
                        <td>
                            @if (is_null($apple->fall)) 
                                <button class="pickApple" id="pick_{{$apple->id}}" data-id="{{$apple->id}}">Сорвать это яблоко</button>
                            @else 
                                Яблоко уже сорвано
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="mt-4">
            {{ $apples->links() }}
        </div>
    @else
        <p>Яблок пока нет.</p>
    @endif
@endsection
</div>
