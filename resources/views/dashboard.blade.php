<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="card">

        <table class="table  table-hover table-bordered table-striped">
            <thead>
                <tr class="">
                    <th scope="col">#</th>
                    <th scope="col">Domain</th>
                    <th scope="col">Message</th>
                    <th scope="col">Error</th>
                    <th scope="col">Date</th>
                    <th scope="col">Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($logs as $key => $log)
                    <tr>
                        <th scope="row">{{ $key +1 }}</th>
                        <td>
                            <a href="http://{{ $log->url }}" target="_blank" >{{ $log->url }}</a>
                        </td>
                        <td>{{ $log->message }}</td>
                        <td>{{ $log->exception }}</td>
                        <td>{{ $log->created_at }}</td>
                        <td>
                            <span class="badge {{ $log->status == 1 ? 'bg-success' : 'bg-danger' }}">
                                {{ $log->status == 1 ? 'Solved' : 'Not Fixed' }}
                            </span>
                        </td>
                    </tr>
                @endforeach

            </tbody>
        </table>

    </div>


</x-app-layout>
