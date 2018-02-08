<div class="back-block form-inline pull-left">
    <label for="_back">@gt('Po zapisaniu')</label>
    <select name="_back" id="_back" class="form-control input-sm">
        <option value="edit"{{ session('_back') == 'edit' ? ' selected' : '' }}>@gt('pozostań w edycji')</option>
        <option value="index"{{ session('_back') == 'index' ? ' selected' : '' }}>@gt('powrót do listy')</option>
        <option value="create"{{ session('_back') == 'create' ? ' selected' : '' }}>@gt('przejdź do dodawania')</option>
    </select>
</div>