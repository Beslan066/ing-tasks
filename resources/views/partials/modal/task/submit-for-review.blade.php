<div id="timeModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center hidden z-50 max-[500px]:p-4">
    <div class="bg-white rounded-lg p-6 w-full max-w-md max-[500px]:p-4">
        <h3 class="text-lg font-semibold mb-4 max-[500px]:text-base max-[500px]:mb-2">
            Отправка на проверку
        </h3>
        <p class="text-gray-600 mb-4 max-[500px]:text-xs max-[500px]:mb-3">
            Укажите фактическое время работы над задачей:
        </p>
        <input type="number" id="actualHours" step="0.5" min="0" placeholder="Часы"
               class="w-full border border-gray-300 rounded-lg px-3 py-2 mb-4 max-[500px]:text-sm max-[500px]:mb-3">
        <div class="flex space-x-3 max-[500px]:flex-col max-[500px]:space-x-0 max-[500px]:space-y-2">
            <button onclick="window.submitForReview()"
                    class="flex-1 bg-orange-600 text-white py-2 rounded-lg hover:bg-orange-700 max-[500px]:text-sm">
                Отправить на проверку
            </button>
            <button onclick="window.closeTimeModal()"
                    class="flex-1 bg-gray-300 text-gray-700 py-2 rounded-lg hover:bg-gray-400 max-[500px]:text-sm">
                Отмена
            </button>
        </div>
    </div>
</div>
