@extends('backend.layouts.app')

@section('title', gt('Treści'))

@section('content')
    <content-content :node='{!! $node or '{}' !!}' :model='{!! isset($model) ? json_encode($model) : '{}' !!}' :tree='{!! $tree !!}' inline-template v-cloak>
        <div>
            @if(isset($model))
                <form action="{{ route('backend.content.content.update', [$node->id, $model->id]) }}" method="post">
                    {{ csrf_field() }}
                    {{ method_field('put') }}

                    <div class="panel panel-mms">
                        <div class="panel-heading">
                            <a href="{{ route('backend.content.content.index', $node->id) }}" class="btn btn-xs btn-default pull-right"><i class="fa fa-times"></i></a>
                            <h3 class="panel-title">
                                @gt('Edycja zawartości')
                            </h3>
                        </div>
                        <div class="panel-body">

                            <div class="row">
                                <div class="col-md-9">
                                    <div class="form-group{{ $errors->has('title') ? ' has-error' : '' }}">
                                        <label for="title">@gt('Tytuł')</label>
                                        <input type="text" name="title" value="{{ old('title', $model->title) }}" id="title" class="form-control"/>
                                        @if ($errors->has('title'))
                                            <div class="help-block"><strong>{{ $errors->first('title') }}</strong></div>
                                        @endif
                                    </div>
                                    <div class="form-group{{ $errors->has('created_at') ? ' has-error' : '' }}">
                                        <label for="created_at">@gt('Data utworzenia')</label>
                                        <input type="text" name="created_at" value="{{ old('created_at', $model->created_at) }}" id="title" class="form-control datetimepicker"/>
                                        @if ($errors->has('created_at'))
                                            <div class="help-block"><strong>{{ $errors->first('created_at') }}</strong></div>
                                        @endif
                                    </div>
                                    @include('content::backend.content.types.'.$model->type)
                                </div>
                                <div class="col-md-3">
                                    <div class="checkbox labeled">
                                        <label>
                                            <input type="hidden" name="is_active" value="0">
                                            <input type="checkbox" name="is_active" id="content_is_active" value="1"{{ old('is_active', $model->is_active) == '1' ? ' checked' : '' }}>
                                            @gt('Aktywna')
                                        </label>
                                        @if ($errors->has('is_active'))
                                            <div class="help-block"><strong>{{ $errors->first('is_active') }}</strong></div>
                                        @endif
                                    </div>
                                </div>
                            </div>

                        </div>
                        <div class="panel-footer">
                            <button type="submit" class="btn btn-primary">@gt('Zapisz')</button>
                        </div>
                    </div>
                </form>
            @endif

            <div class="panel panel-mms">
                <div class="panel-heading">
                    <h3 class="panel-title">@gt('Lista zawartości')</h3>
                </div>
                <div class="panel-body">

                    @if(isset($node))
                        <div class="row">
                            @foreach($template['spaces'] as $space)
                                <div class="{{ $space['class'] }}">
                                    <div class="panel panel-content-list">
                                        <div class="panel-heading">
                                            <div class="btn-group">
                                                <button type="button" class="btn btn-xs btn-success dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                    @gt('Dodaj') <span class="caret"></span>
                                                </button>
                                                <ul class="dropdown-menu dropdown-menu-right">
                                                    @foreach($space['types'] as $type)
                                                        <li><a href="{{ route('backend.content.content.create', [$node->id, $type, $space['slug']]) }}">{{ $types[$type]['name'] }}</a></li>
                                                    @endforeach
                                                </ul>
                                            </div>
                                            <h3 class="panel-title">@gt($space['name'])</h3>
                                        </div>

                                        <div class="list-group" v-sortable="sortableOptions">
                                            @foreach($contents[$space['slug']] as $content)
                                                <div class="list-group-item content-item{{ isset($model) && $model->id == $content->id ? ' edit' : ' ' }}" data-id="{{ $content->id }}">
                                                    <div class="row">
                                                        <div class="col-xs-7">
                                                            <i class="fa fa-arrows content-handle"></i>
                                                            <span class="label label-info">{{ $types[$content->type]['name'] }}</span>
                                                            {{ $content->title }}
                                                        </div>
                                                        <div class="col-xs-5 text-right">
                                                            <input type="checkbox" name="is_active" class="content_is_active" data-id="{{ $content->id }}" value="1"{{ $content->is_active ? ' checked' : '' }}>

                                                            <a href="{{ route('backend.content.content.edit', [$node->id, $content->id]) }}" title="@gt('Edytuj')" class="btn btn-xs btn-default">
                                                                <i class="fa fa-edit"></i>
                                                            </a>
                                                            <a href="{{ route('backend.content.content.duplicate', [$node->id, $content->id]) }}" title="@gt('Duplikuj')" class="btn btn-xs btn-default">
                                                                <i class="fa fa-files-o"></i>
                                                            </a>
                                                            <form method="post" action="{{ route('backend.content.content.destroy', [$node->id, $content->id]) }}" class="form-delete">
                                                                {{ csrf_field() }}
                                                                {{ method_field('delete') }}
                                                                <button type="button" title="@gt('Usuń')" class="confirm-delete btn btn-xs btn-danger">
                                                                    <i class="fa fa-fw fa-trash"></i>
                                                                </button>
                                                            </form>
                                                        </div>
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p>@gt('Wybierz kategorię aby wyświetlić listę treści.')</p>
                    @endif

                </div>
            </div>

            <div class="panel panel-mms">
                <div class="panel-heading">
                    <h3 class="panel-title">@gt('Drzewo kategorii')</h3>
                </div>
                <div class="panel-body" id="vue-content-tree">

                    <ul class="tree" v-sortable="{handle: '.handle', onUpdate: setPosition}">
                        <content-tree-item v-for="item in tree" :node_id="node.id" :item="item" :key="item.id" :open_nodes="open_nodes" v-on:setparent="setParent(item)" v-on:setopen="setOpen(item)"></content-tree-item>
                    </ul>

                </div>
            </div>
        </div>
    </content-content>
@endsection