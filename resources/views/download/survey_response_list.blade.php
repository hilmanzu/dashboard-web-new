<table>
    <tr>
        <td>No</td>
        <td>Kategori</td>
        <td>Waktu Pengisian</td>
        <td>Periode</td>
        <td>Tahun</td>
    </tr>
    @foreach ($data as $key => $row)
        <tr>
            <td>{{ $key + 1 }}</td>
            <td>{{ $row->survey_name }}</td>
            <td>{{ date_format($row->created_at, 'd M Y') }}</td>
            <td>Semester {{ $row->semester }}</td>
            <td>{{ $row->year }}</td>
        </tr>
    @endforeach
</table>
