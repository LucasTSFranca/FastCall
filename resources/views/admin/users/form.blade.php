@extends('layouts.app')
@section('title', isset($user) ? 'Editar Usuário' : 'Novo Usuário')

@section('content')
<div class="form-narrow">
    <div class="page-header" style="margin-bottom:1.5rem;">
        <div>
            <p class="page-eyebrow"><x-icon name="users" :size="13" /> Equipe</p>
            <h1 class="page-title">{{ isset($user) ? 'Editar usuário' : 'Novo usuário' }}</h1>
        </div>
        <a href="{{ $isAdmin ? route('admin.users.index') : route('queue.index') }}" class="btn btn-ghost">
            <x-icon name="arrow-left" :size="16" /> Voltar
        </a>
    </div>

    <div class="card">
        <div class="card-body">
            <form
                method="POST"
                action="{{ isset($user) ? route('admin.users.update', $user) : route($isAdmin ? 'admin.users.store' : 'employees.store') }}"
            >
                @csrf
                @if(isset($user)) @method('PUT') @endif

                @if($isAdmin)
                    <div class="form-group">
                        <label class="form-label" for="empresa_id">Empresa vinculada</label>
                        <select id="empresa_id" name="empresa_id" class="form-select">
                            <option value="">— Nenhuma (administrador global) —</option>
                            @foreach($companies as $company)
                                <option value="{{ $company->id }}"
                                    {{ old('empresa_id', $user?->empresa_id) == $company->id ? 'selected' : '' }}>
                                    {{ $company->nome }}
                                </option>
                            @endforeach
                        </select>
                        @error('empresa_id') <span class="form-error">{{ $message }}</span> @enderror
                    </div>
                @else
                    <div class="form-group">
                        <label class="form-label" for="empresa">Empresa</label>
                        <input id="empresa" class="form-input" value="{{ $company?->nome }}" disabled>
                    </div>
                @endif

                <div class="form-group">
                    <label class="form-label" for="nome">Nome *</label>
                    <input id="nome" type="text" name="nome" class="form-input" required
                           value="{{ old('nome', $user?->nome) }}" placeholder="Nome completo">
                    @error('nome') <span class="form-error">{{ $message }}</span> @enderror
                </div>

                <div class="form-group">
                    <label class="form-label" for="email">E-mail *</label>
                    <input id="email" type="email" name="email" class="form-input" required
                           value="{{ old('email', $user?->email) }}" placeholder="email@exemplo.com">
                    @error('email') <span class="form-error">{{ $message }}</span> @enderror
                </div>

                <div class="form-group">
                    <label class="form-label" for="password">
                        Senha {{ isset($user) ? '(deixe em branco para manter)' : '*' }}
                    </label>
                    <input id="password" type="password" name="password" class="form-input"
                           {{ isset($user) ? '' : 'required' }} placeholder="Mínimo 8 caracteres" minlength="8">
                    @error('password') <span class="form-error">{{ $message }}</span> @enderror
                </div>

                <div class="form-group">
                    <label class="form-label" for="password_confirmation">
                        Confirmar senha {{ isset($user) ? '(se alterar)' : '*' }}
                    </label>
                    <input id="password_confirmation" type="password" name="password_confirmation"
                           class="form-input" placeholder="Repita a senha"
                           {{ isset($user) ? '' : 'required' }}>
                </div>

                @if($isAdmin)
                    <div class="form-group">
                        <label class="form-label" for="perfil">Perfil *</label>
                        <select id="perfil" name="perfil" class="form-select" required>
                            <option value="atendente" {{ old('perfil', $user?->perfil) === 'atendente' ? 'selected' : '' }}>Atendente</option>
                            <option value="gerente" {{ old('perfil', $user?->perfil) === 'gerente' ? 'selected' : '' }}>Gerente</option>
                            <option value="administrador" {{ old('perfil', $user?->perfil) === 'administrador' ? 'selected' : '' }}>Administrador</option>
                        </select>
                        @error('perfil') <span class="form-error">{{ $message }}</span> @enderror
                    </div>
                @else
                    <input type="hidden" name="perfil" value="atendente">
                    <p class="form-label">Perfil: Atendente</p>
                @endif

                <div class="form-group">
                    <label class="form-toggle">
                        <input type="hidden" name="ativo" value="0">
                        <input type="checkbox" name="ativo" value="1"
                               {{ (bool) old('ativo', $user ? $user->ativo : true) ? 'checked' : '' }}
                               {{ isset($user) && $user->id === auth()->id() ? 'disabled' : '' }}>
                        <span class="form-label" style="margin:0;">
                            Usuário ativo
                            @if(isset($user) && $user->id === auth()->id())
                                <span class="form-hint">(sua própria conta)</span>
                            @endif
                        </span>
                    </label>
                    <span class="form-hint">Usuários desativados são impedidos de fazer login no sistema.</span>
                </div>

                <div class="form-actions">
                    <a href="{{ $isAdmin ? route('admin.users.index') : route('queue.index') }}" class="btn btn-ghost">Cancelar</a>
                    <button type="submit" class="btn btn-accent">
                        {{ isset($user) ? 'Salvar alterações' : 'Criar usuário' }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
