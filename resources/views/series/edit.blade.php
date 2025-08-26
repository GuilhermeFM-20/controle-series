<x-layout title="Editar Séries">
       <x-series.form :action="route('series.update',$serie->id)" :nome="old('nome')" :update="true" />
</x-layout>
