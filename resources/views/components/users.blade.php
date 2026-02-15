@props(['users'])
<div>
    <table class="table">
        <tr>
        <td>id</td>
        <td>nom</td>
        <td>prenom</td>
    </tr>
    @foreach($users as $n)
    <tr>
    <td>{{$n['id']}}</td>
    <td>{{$n['nom']}}</td>
    <td>{{$n['prenom']}}</td>
    </tr>
    @endforeach
    </table>
    
</div>