<div class="modal-backdrop" id="rename-modal" hidden>
    <div class="modal" role="dialog" aria-modal="true" aria-labelledby="rename-title">
        <div class="modal-header">
            <h2 id="rename-title">Переименование файла</h2>
            <button class="modal-close" type="button" aria-label="Закрыть" data-rename-close>&times;</button>
        </div>

        <form method="POST" id="rename-form" action="{{ route('files.rename', 0) }}">
            @csrf
            @method('PATCH')

            <div class="modal-body">
                <label for="rename-input">Новое имя файла</label>
                <input type="text" id="rename-input" name="file_name" placeholder="введите новое имя файла" maxlength="255" required>
            </div>

            <div class="modal-actions">
                <button class="button secondary" type="button" data-rename-cancel>Отмена</button>
                <button class="button" type="submit">Переименовать</button>
            </div>
        </form>
    </div>
</div>
