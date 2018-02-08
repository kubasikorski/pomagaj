@extends('backend.layouts.app')

@section('title', trans('Drzewo kategorii'))

@section('content')
    <content-tree :node='{!! $model or '{}' !!}' :src_parent='{!! $model_parent or '{}' !!}' :tree='{!! $tree !!}' :templates='@json($templates)' inline-template v-cloak>
        <div>
            <form method="post" action="{{ route('backend.content.tree.store') }}">
                {{ csrf_field() }}

                <div class="panel panel-mms">
                    <div class="panel-heading">
                        <h3 class="panel-title">@gt('Dodawanie')</h3>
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