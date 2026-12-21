<div id="rejectModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center hidden z-50 max-[500px]:p-4">
    <div class="bg-white rounded-lg p-6 w-full max-w-md max-[500px]:p-4">
        <h3 class="text-lg font-semibold mb-4 max-[500px]:text-base max-[500px]:mb-2">
            Отказ от задачи
        </h3>
        <p class="text-gray-600 mb-4 max-[500px]:text-xs max-[500px]:mb-3">
            Пожалуйста, укажите причину отказа от задачи:
        </p>
        <textarea id="rejectReason" placeholder="Причина отказа..."
                  class="w-full border border-gray-300 rounded-lg px-3 py-2 mb-4 h-24 resize-none max-[500px]:text-sm max-[500px]:h-20 max-[500px]:mb-3"></textarea>
        <div class="flex space-x-3 max-[500px]:flex-col max-[500px]:space-x-0 max-[500px]:space-y-2">
            <button onclick="window.submitRejection()"
                    class="flex-1 bg-red-600 text-white py-2 rounded-lg hover:bg-red-700 max-[500px]:text-sm">
                Подтвердить отказ
            </button>
            <button onclick="window.closeRejectModal()"
                    class="flex-1 bg-gray-300 text-gray-700 py-2 rounded-lg hover:bg-gray-400 max-[500px]:text-sm">
                Отмена
            </button>
        </div>
    </div>
</div>
