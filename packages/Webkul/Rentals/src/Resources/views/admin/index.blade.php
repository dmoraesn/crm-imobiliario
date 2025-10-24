<x-admin::layouts>
    {{-- Título da Página --}}
    <x-slot:title>
        @lang('rentals::app.admin.title')
    </x-slot>

    <div class="flex-1 max-sm:px-0">
        <div class="flex items-center justify-between">
            <p class="text-xl font-bold text-gray-800 dark:text-white">
                @lang('rentals::app.admin.title')
            </p>

            <div class="flex items-center gap-x-2.5">
                {{-- Botão de Adicionar Novo --}}
                <div class="flex items-center gap-x-2.5">
                    <button
                        type="button"
                        class="primary-button"
                    >
                        Adicionar Aluguel
                    </button>
                </div>
            </div>
        </div>

        {{-- Conteúdo da Página (Grid/Tabela) --}}
        <x-admin::datagrid src="{{ route('admin.rentals.index') }}" />
    </div>
</x-admin::layouts>