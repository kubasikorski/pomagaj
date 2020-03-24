<form action="{{ route('backend.crm.kids.elearning.update', $model->id) }}" method="post">
    {{ csrf_field() }}
    {{ method_field('put') }}
    <div class="panel panel-mms">
        <div class="panel-heading">
            <h3 class="panel-title">@gt('Dostęp do e-learning')</h3>
        </div>
        <div class="panel-body">
            @include('crm::backend.kids.elearning.node',['kid'=>$model,'elearning_node'=>$elearning_node])
            @foreach($elearning_node->children as $node)
                @include('crm::backend.kids.elearning.node',['kid'=>$model,'elearning_node'=>$node])
            @endforeach
        </div>
        <div class="panel-footer">
            <button type="submit" class="btn btn-primary">@gt('Zapisz zmiany')</button>
        </div>
    </div>
</form>