@extends('layouts.slider')
@section('student')
<div class="container-fluid mt-4">

    <h4 class="mb-4 text-center">Student Details</h4>

    <div class="table-responsive">
        <table class="table table-bordered table-hover align-middle">
            <thead class="table-dark">
                @php
                    $students = [
                        [
                            'name' => 'json',
                            'regno' => 'SEU/IS/21/ICT/002',
                            'tele' => '070135334',
                            'email' => 'json@gmail.com',
                            'status' => 'active'
                        ],
                        [
                            'name' => 'Nick',
                            'regno' => 'SEU/IS/21/ICT/003',
                            'tele' => '070135334',
                            'email' => 'nick@gmail.com',
                            'status' => 'inactive'
                        ],
                        [
                            'name' => 'Smith',
                            'regno' => 'SEU/IS/21/ICT/004',
                            'tele' => '070135334',
                            'email' => 'Smith@gmail.com',
                            'status' => 'active'
                        ],
                    ];
                @endphp


                <tr class="text-center">
                    <th>No.</th>
                    <th>Name</th>
                    <th>Registration No.</th>
                    <th>Telephone No.</th>
                    <th>Email</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($students as $index => $student)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td>{{ $student['name'] }}</td>
                    <td class="text-center">{{ $student['regno'] }}</td>
                    <td class="text-center">{{ $student['tele'] }}</td>
                    <td>{{ $student['email'] }}</td>
                    <td class="text-center">
                        <span class="badge bg-{{ $student['status']=='active'?'success':'secondary' }}">{{ $student['status'] }}</span>
                    </td>
                    <td class="text-center">
                        <button class="btn btn-primary btn-sm">View</button>
                        <button class="btn btn-warning btn-sm">Edit</button>
                        <button class="btn btn-danger btn-sm">Delete</button>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
