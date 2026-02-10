<x-app-layout>
    <h2 class="font-semibold text-xl text-gray-800 ">
        <style>
            .body {
                display: flex;
                justify-content: center;
                margin-left: 100px;
            }

            .card {
                background: white;
                padding: 20px;
                border-radius: 12px;
                box-shadow: 0 10px 25px rgba(0, 0, 0, .1);
                margin-top: 20px;
                margin-left: 150px;
            }

            h2 {
                text-align: center;
                font-size: 24px;
                font-weight: bold;
                margin-bottom: 15px;
            }

            label {
                font-weight: 600;
                margin-top: 10px;
                display: block;
            }

            select,
            input {
                width: 100%;
                padding: 8px;
                margin-top: 5px;
                border-radius: 8px;
                border: 1px solid #ccc;
            }

            button {
                padding: 8px 15px;
                border: none;
                border-radius: 6px;
                cursor: pointer;
            }

            .save-btn {
                background: #2980b9;
                color: white;
                width: 100%;
                margin-top: 15px;
            }

            .table {
                width: 100%;
                border-collapse: collapse;
                margin-top: 20px;
            }

            .table th,
            .table td {
                padding: 8px;
                border-bottom: 1px solid #eee;
                text-align: center;
            }

            .edit {
                background: orange;
                color: white;
                padding: 5px;
            }

            .delete {
                background: red;
                color: white;
                padding: 5px;
            }
        </style>

        <div class="body">

                <div class="card">

                    <h2>{{ isset($fee) ? 'Update Fee' : 'Add Semester Fee' }}</h2>

                    @if(session('success'))
                    <div style="color:green">{{ session('success') }}</div>
                    @endif

                    <form method="POST"
                        action="{{ isset($fee) ? route('admin.semester-fee.update',$fee->id) : route('admin.semester-fee.store') }}">

                        @csrf
                        @if(isset($fee))
                        @method('PUT')
                        @endif

                        <label>Department</label>
                        <select name="department">
                            <option>SWE</option>
                            <option>CSE</option>
                            <option>NFE</option>
                            <option>EEE</option>
                        </select>

                        <label>Semester</label>
                        <select name="semester">
                            <option>Spring-26</option>
                            <option>Fall-25</option>
                        </select>

                        <label>Fee Type</label>
                        <select name="fee_type">
                            <option>Midterm</option>
                            <option>Final</option>
                            <option>Transport</option>
                        </select>

                        <label>Amount</label>
                        <input type="number" name="amount"
                            value="{{ $fee->amount ?? '' }}" required>

                        <button class="save-btn">
                            {{ isset($fee) ? 'Update Fee' : 'Save Fee' }}
                        </button>

                    </form>

                </div>


                <div class="card">

                    <h2>All Semester Fees</h2>

                    <table class="table">
                        <thead>
                            <tr>
                                <th>Department</th>
                                <th>Semester</th>
                                <th>Type</th>
                                <th>Amount</th>
                                <th>Action</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach($fees as $f)
                            <tr>
                                <td>{{ $f->department }}</td>
                                <td>{{ $f->semester }}</td>
                                <td>{{ $f->fee_type }}</td>
                                <td>{{ $f->amount }}</td>

                                <td>
                                    <a href="{{ route('admin.semester-fee.edit',$f->id) }}">
                                        <button class="edit">Edit</button>
                                    </a>

                                    <form style="display:inline"
                                        action="{{ route('admin.semester-fee.delete',$f->id) }}"
                                        method="POST">

                                        @csrf
                                        @method('DELETE')

                                        <button class="delete"
                                            onclick="return confirm('Delete?')">
                                            Delete
                                        </button>

                                    </form>
                                </td>

                            </tr>
                            @endforeach
                        </tbody>

                    </table>

                </div>

            </div>

</x-app-layout>