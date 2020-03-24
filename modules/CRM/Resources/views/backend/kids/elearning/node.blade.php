<div class="checkbox">
    <label for="node_{{$elearning_node->id}}">
        <input @if($elearning_node->hasKidGrants($kid->id)) checked @endif type="checkbox"
               name="elearning_none[{{$elearning_node->id}}]" value="{{$elearning_node->id}}"
               id="node_{{$elearning_node->id}}"/> {{$elearning_node->title}}
    </label>
</div>