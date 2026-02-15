<x-master title="page d'accueil">
    {{-- c'est une slot --}}
<table class="table">
    <tr>
        <td>id</td>
        <td>name</td>
        <td>email</td>
        <td>bio</td>
        <td>Action</td>
    </tr>
@foreach ($profiles as $profile)
<tr>
<td>{{$profile->id}}</td>
<td>{{$profile->name}}</td>
<td>{{$profile->email}}</td>
<td>{{Str::limit($profile->bio,9)}}</td>
<td><a href="{{ url('profiles/' . $profile->id) }}">show</a></td>
    </tr>
</tr>   
@endforeach
{{-- <td><a class="btn btn-outline-info" href="/s/show/{{$profile->id}}">Afficher</a></td> --}}
{{-- <td><a class="btn btn-outline-info" href="{{ route('s.show', $profile->id) }}">Afficher</a></td> --}}

</table>
<a href="s/{id}">show</a>
{{$profiles->links('pagination::bootstrap-5')}}

</x-master>

