<div class="row">
    <div class="col-md-8">
        <div class="form-group{{ $errors->has('title') ? ' has-error' : '' }}">
            <label for="title" class="required">@gt('Tytuł')</label>
            <input type="text" name="title" value="{{ old('title', $model->title) }}" id="title" class="form-control">
            @if ($errors->has('title'))
                <div class="help-block"><strong>{{ $errors->first('title') }}</strong></div>
            @endif
        </div>

        @if($model->id)
            <div class="form-group">
                <label for="url">@gt('URL')</label>
                <div class="input-group">
                    <input type="text" value="{{ $url = config('app.protocol').'://'.session()->get('domain.domain').'/'.$model->url->url }}" id="url" class="form-control" readonly>
                    <div class="input-group-btn">
                        <a href="{{ $url }}" class="btn btn-default"><i class="fa fa-external-link"></i></a>
                    </div>
                </div>
            </div>
        @endif

        <div class="form-group{{ $errors->has('parent_id') ? ' has-error' : '' }}">
            <label for="parent_title">@gt('Kategoria nadrzędna')</label>
            <input type="hidden" id="old_parent_id" value="{{ old('parent_id', $model->parent_id) }}">
            <input type="hidden" name="parent_id" id="parent_id" v-model="parent.id">
            <div class="input-group">
                <input type="text" name="parent_title" id="parent_title" class="form-control" readonly v-model="parent.title"/>
                <div class="input-group-btn">
                    <button class="btn btn-default" type="button" v-on:click="resetParent"><i class="fa fa-eraser"></i></button>
                </div>
            </div>
            @if ($errors->has('parent_id'))
                <div class="help-block"><strong>{{ $errors->first('parent_id') }}</strong></div>
            @endif
        </div>

        <div class="form-group">
            <label for="redirect">@gt('Przekierowanie')</label>
            <div class="input-group">
                <input type="text" name="redirect" value="{{ old('redirect', $model->redirect) }}" id="redirect" class="form-control" v-model="node.redirect" v-on:keyup="resetRedirect"/>
                <div class="input-group-select">
                    <select class="form-control" v-model="redirect">
                        <option value=""></option>
                        <optgroup v-for="group in links" :label="group.title">
                            <option v-for="link in group.menu" v-bind:value="link.value">@{{ link.title }}</option>
                        </optgroup>
                    </select>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-3">
                <div class="form-group{{ $errors->has('is_active') ? ' has-error' : '' }}">
                    <div class="checkbox">
                        <label>
                            <input type="hidden" name="is_active" value="0">
                            <input type="checkbox" name="is_active" value="1"{{ old('is_active', $model->is_active) == '1' ? ' checked' : '' }}>
                            @gt('Aktywna')
                        </label>
                    </div>
                    @if ($errors->has('is_active'))
                        <div class="help-block">{{ $errors->first('is_active') }}</div>
                    @endif
                </div>
            </div>
            <div class="col-md-3">
                <div class="form-group{{ $errors->has('is_visible') ? ' has-error' : '' }}">
                    <div class="checkbox">
                        <label>
                            <input type="hidden" name="is_visible" value="0">
                            <input type="checkbox" name="is_visible" value="1"{{ old('is_visible', $model->is_visible) == '1' ? ' checked' : '' }}>
                            @gt('Widoczna')
                        </label>
                    </div>
                    @if ($errors->has('is_visible'))
                        <div class="help-block">{{ $errors->first('is_visible') }}</div>
                    @endif
                </div>
            </div>
            <div class="col-md-3">
                <div class="form-group{{ $errors->has('is_submenu_visible') ? ' has-error' : '' }}">
                    <div class="checkbox">
                        <label>
                            <input type="hidden" name="is_submenu_visible" value="0">
                            <input type="checkbox" name="is_submenu_visible" value="1"{{ old('is_submenu_visible', $model->is_submenu_visible) == '1' ? ' checked' : '' }}>
                            @gt('Widoczna w bocznym menu')
                        </label>
                    </div>
                    @if ($errors->has('is_visible'))
                        <div class="help-block">{{ $errors->first('is_visible') }}</div>
                    @endif
                </div>
            </div>
            <div class="col-md-3">
                <div class="form-group{{ $errors->has('is_home') ? ' has-error' : '' }}">
                    <div class="checkbox">
                        <label>
                            <input type="hidden" name="is_home" value="0">
                            <input type="checkbox" name="is_home" value="1"{{ old('is_home', $model->is_home) == '1' ? ' checked' : '' }}>
                            @gt('Strona główna')
                        </label>
                    </div>
                    @if ($errors->has('is_home'))
                        <div class="help-block">{{ $errors->first('is_home') }}</div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="form-group{{ $errors->has('template') ? ' has-error' : '' }}">
            <label for="template_id" class="required">@gt('Szablon')</label>
            <div class="radio" v-for="template in templates">
                <label>
                    <input type="radio" name="template" :value="template.slug" :checked="templateChecked(template)">
                    @{{ template.name }}
                </label>
            </div>
            @if ($errors->has('template'))
                <div class="help-block"><strong>{{ $errors->first('template') }}</strong></div>
            @endif
        </div>
    </div>
</div>