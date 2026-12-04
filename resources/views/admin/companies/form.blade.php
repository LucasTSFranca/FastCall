@extends('layouts.app')
@section('title', isset($company) ? 'Editar Empresa' : 'Nova Empresa')

@section('content')
<div class="form-narrow">
    <div class="page-header" style="margin-bottom:1.5rem;">
        <div>
            <p class="page-eyebrow"><x-icon name="building" :size="13" /> Administração</p>
            <h1 class="page-title">{{ isset($company) ? 'Editar empresa' : 'Nova empresa' }}</h1>
        </div>
        <a href="{{ route('admin.companies.index') }}" class="btn btn-ghost">
            <x-icon name="arrow-left" :size="16" /> Voltar
        </a>
    </div>

    <div class="card">
        <div class="card-body">
            <form
                method="POST"
                action="{{ isset($company) ? route('admin.companies.update', $company) : route('admin.companies.store') }}"
            >
                @csrf
                @if(isset($company)) @method('PUT') @endif

                <div class="form-group">
                    <label class="form-label" for="nome">Nome da empresa *</label>
                    <input id="nome" type="text" name="nome" class="form-input" required
                           value="{{ old('nome', $company?->nome) }}" placeholder="Restaurante Exemplo">
                    @error('nome') <span class="form-error">{{ $message }}</span> @enderror
                </div>

                <div class="form-group">
                    <label class="form-label" for="cnpj">CNPJ</label>
                    <input id="cnpj" type="text" name="cnpj" class="form-input"
                           value="{{ old('cnpj', $company?->cnpj) }}" placeholder="00.000.000/0001-00" maxlength="18">
                    @error('cnpj') <span class="form-error">{{ $message }}</span> @enderror
                </div>

                <div class="form-group">
                    <label class="form-label" for="tema">Tema padrão *</label>
                    <select id="tema" name="tema" class="form-select" required>
                        @foreach(config('themes') as $themeKey => $theme)
                            <option value="{{ $themeKey }}" {{ old('tema', $company?->tema) === $themeKey ? 'selected' : '' }}>
                                {{ $theme['name'] }} — {{ $theme['harmony'] }}
                            </option>
                        @endforeach
                    </select>
                    @error('tema') <span class="form-error">{{ $message }}</span> @enderror
                </div>

                <div class="form-group">
                    <label class="form-toggle">
                        <input type="hidden" name="ativo" value="0">
                        <input type="checkbox" name="ativo" value="1"
                               {{ (bool) old('ativo', $company ? $company->ativo : true) ? 'checked' : '' }}>
                        <span class="form-label" style="margin:0;">Empresa ativa</span>
                    </label>
                    <span class="form-hint">Empresas inativas não permitem novos atendimentos.</span>
                </div>

                <div class="form-actions">
                    <a href="{{ route('admin.companies.index') }}" class="btn btn-ghost">Cancelar</a>
                    <button type="submit" class="btn btn-accent">
                        {{ isset($company) ? 'Salvar alterações' : 'Criar empresa' }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
