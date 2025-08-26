 <form method="post" action="{{ $action }}">
    @csrf
    @if($update)
        @method('PUT')
    @endif
    <div class="mb-3">
        <label for="name" class="form-label">Nome:</label>
        <input type="text" id="name" name="nome" class="form-control"
        @isset($serie)
            value="{{ $serie->nome ?? '' }}"
        @endisset>
    </div>
    <a href="{{ route('series.index') }}" class="btn btn-info btn-sm" >Voltar</a>
    <button type="submit" class="btn btn-primary">Adicionar</button>
</form>
