<x-layout title="Séries">

    <a href="{{ route('series.create') }}" class="btn btn-dark mb-1">Adicionar</a>

    @isset($message)
        <div class="alert alert-success">
            {{ $message }}
        </div>
    @endisset

    <ul class="list-group">
        @foreach ($series as $serie)
            <li class="list-group-item d-flex  justify-content-between">
                {{$serie->nome}}

                <div class="d-flex  align-items-center">
                    <a href="{{ route('series.edit',$serie->id) }}" class="btn btn-info btn-sm">Editar</a>
                    <form action="{{ route('series.destroy',$serie->id) }}" method="post" >
                    @csrf
                    @method('delete',$serie->id)
                    <button class="btn btn-danger btn-sm">X</button>
                    </form>
                </div>
            </li>
        @endforeach
    </ul>

</x-layout>
