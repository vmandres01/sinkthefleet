<thead>
<tr>
    <th>Identificador</th>
    <th>Tema</th>
    <th>Acciones</th>
</tr>
</thead>
<tbody id="tbody-themes">
    @foreach( $themes as $theme )
        <tr id="tr-{{$theme->id}}">
            <td>{{ $theme->id }}</td>
            <td>{{ $theme->theme }}</td>
            <td>
                <a href='/themes/edit/{{$theme->id}}' style='color:black;'><span class='material-icons'>edit</span></a>
                @if ( !$theme->itsInUse() )
                <a href='javascript:void(0)' style='color:black;'><span class='material-icons themes-delete' data-modalcontent='{{$theme->theme}}' data-id='{{$theme->id}}'>delete</span>
                @endif
                </a>
            </td>
        </tr>
    @endforeach
</tbody>