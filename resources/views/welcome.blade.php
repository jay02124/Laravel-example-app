<a href="/adduser">add user</a>

@foreach ($user as $data )
    {{$data->id}}
    {{$data->name}}
    {{$data->email}}
    {{$data->password}}
@endforeach
