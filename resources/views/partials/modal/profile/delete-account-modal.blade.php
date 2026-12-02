<dialog id="delete-account-modal"
        class="m-auto p-0 border-0 bg-white rounded-[24px] w-full max-w-md overflow-hidden shadow-2xl shadow-slate-900/10
               backdrop:bg-slate-900/40 backdrop:backdrop-blur-sm max-[500px]:w-[98%]">

    <!-- Заголовок -->
    <div class="border-b border-slate-100">
        <div class="flex justify-between items-center px-8 py-6 max-[500px]:px-5 max-[500px]:py-4">
            <div>
                <h3 class="text-[22px] font-semibold text-slate-800 tracking-tight max-[500px]:text-xl">Удаление аккаунта</h3>
                <p class="text-[13px] text-slate-400 mt-0.5 max-[500px]:text-[12px]">Это действие нельзя отменить</p>
            </div>
            <button type="button" onclick="this.closest('dialog').close()"
                    class="text-slate-400 hover:text-slate-700 bg-slate-50 hover:bg-slate-100 transition-all duration-200 p-2.5 rounded-full focus:outline-none focus:ring-2 focus:ring-slate-200">
                <i class="fas fa-times text-sm"></i>
            </button>
        </div>
    </div>

    <!-- Форма -->
    <form method="POST" action="{{ route('profile.destroy') }}"
          class="px-8 py-6 space-y-6 max-[500px]:px-5 max-[500px]:py-4">
        @csrf
        @method('DELETE')

        <!-- Предупреждение -->
        <div class="flex gap-3 p-4 bg-rose-50/70 border border-rose-100 rounded-xl">
            <div class="w-9 h-9 shrink-0 bg-white rounded-full flex items-center justify-center border border-rose-100">
                <i class="fas fa-exclamation-triangle text-sm text-rose-500"></i>
            </div>
            <div>
                <p class="text-[13px] font-medium text-slate-700">Вы уверены, что хотите удалить аккаунт?</p>
                <p class="text-[12px] text-rose-600 mt-0.5">Все ваши данные будут удалены без возможности восстановления.</p>
            </div>
        </div>

        <!-- Пароль -->
        <div class="space-y-1.5">
            <label for="delete-password" class="block text-slate-600 text-[13px] font-medium max-[500px]:text-[12px]">
                Пароль <span class="text-rose-500">*</span>
            </label>
            <input type="password" name="password" id="delete-password" required
                   placeholder="Введите ваш пароль"
                   class="w-full px-4 py-2.5 bg-slate-50/50 border border-slate-200 rounded-xl focus:bg-white focus:outline-none focus:border-rose-500 focus:ring-4 focus:ring-rose-500/10 transition-all duration-200 text-slate-700 placeholder-slate-400 text-sm hover:border-slate-300">
            @error('password', 'userDeletion')
                <p class="text-[12px] text-rose-600">{{ $message }}</p>
            @enderror
        </div>

        <!-- Кнопки действий -->
        <div class="flex justify-end items-center gap-3 pt-6 border-t border-slate-100 max-[500px]:flex-col-reverse max-[500px]:gap-3">
            <x-ui.button variant="secondary" onclick="this.closest('dialog').close()">
                Отмена
            </x-ui.button>

            <button type="submit"
                    class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl bg-rose-600 hover:bg-rose-700 text-white text-sm font-medium transition-all duration-200 focus:outline-none focus:ring-4 focus:ring-rose-500/20 max-[500px]:w-full">
                <i class="fas fa-trash-alt text-xs"></i>
                Да, удалить аккаунт
            </button>
        </div>
    </form>
</dialog>

<script>
    (function () {
        const modal = document.getElementById('delete-account-modal');
        modal.addEventListener('click', (e) => {
            if (e.target === modal) modal.close();
        });

        modal.addEventListener('close', () => {
            modal.querySelector('input[name="password"]').value = '';
        });
        @if ($errors->userDeletion->isNotEmpty())
            modal.showModal();
        @endif
    })();
</script>
