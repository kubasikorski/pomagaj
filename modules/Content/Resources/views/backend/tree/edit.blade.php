@extends('backend.layouts.app')

@section('title', trans('Drzewo kategorii'))

@section('buttons')
    @grant('content-tree-create')
    <a href="{{ route('backend.content.tree.index') }}" class="btn btn-success"><i class="fa fa-plus"></i> @gt('Dodaj wpis')</a>
    @endgrant
@endsection

@section('content')
    <content-tree :node='{!! $model or '{}' !!}' :src_parent='{!! $model_parent or '{}' !!}' :tree='{!! $tree !!}' :templates='@json($templates)' inline-template v-cloak>
        <div>
            <form method="post" action="{{ route('backend.content.tree.update', $model->id) }}">
                {{ csrf_field() }}
                {{ method_field('put') }}

                <div class="panel panel-mms">
                    <div class="panel-heading">
                        <h3 class="panel-title">@gt('Edycja')</h3>
                    </div>
                    <div class="panel-body">

                        @include('content::backend.tree._form')

                    </div>
                    <div class="panel-footer">
                        @include('backend.partials.back')
                        <button type="submit" class="btn btn-primary">@gt('Zapisz')</button>
                    </div>
                </div>
            </form>

            <div class="panel panel-mms">
                <div class="panel-heading">
                    <h3 class="panel-title">@gt('Drzewo kategorii')</h3>
                </div>
                <div class="panel-body">

                    <ul class="tree" v-sortable="{handle: '.handle', onUpdate: setPosition}">
                        <content-tree-item v-for="item in tree" :node_id="node.id" :item="item" :key="item.id" :open_nodes="open_nodes" v-on:setparent="setParent" v-on:setposition="setPosition" v-on:setopen="setOpen"></content-tree-item>
                    </ul>

                </div>
            </div>
        </div>
    </content-tree>
@endsection