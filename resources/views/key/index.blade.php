<x-app-layout>
    {{-- <a href="" class="inline-flex border font-sans font-medium text-center transition-all duration-300 ease-in disabled:opacity-50 disabled:shadow-none disabled:cursor-not-allowed data-[shape=pill]:rounded-full data-[width=full]:w-full focus:shadow-none text-sm rounded-md py-2 px-4 shadow-sm hover:shadow-md bg-slate-800 border-slate-800 text-slate-50 hover:bg-slate-700 hover:border-slate-700">Create Key</a> --}}
    <!-- From Uiverse.io by mrhyddenn -->
    <button class="custom-btn ms-2"  type="button"  data-bs-toggle="modal" data-bs-target="#exampleModal">
        <span>Create key</span>
    </button>
    <div class="card">
        <table class="table  table-hover table-bordered table-striped">
            <thead>
                <tr class="">
                    <th scope="col">#</th>
                    <th scope="col">Name</th>
                    <th scope="col">key</th>
                    <th scope="col">Date</th>
                    <th scope="col">Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($keys as  $key => $item)
                    <tr>
                        <th scope="row">{{ $key + 1 }}</th>
                        <td> {{ $item->name ?? '' }}   </td>
                        <td class="d-flex justify-content-between align-items-center">

                            {{ $item->key ?? '' }}
                            <button class="copy-btn" data-key="{{ $item->key }}">Copy</button>
                        </td>
                        <td>{{ $item->created_at }}</td>
                        <td>
                            <form action="{{ route('key.destroy', $item->id) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="delete-btn">Delete</button>
                            </form>
                        </td>
                    </tr>
                @endforeach

            </tbody>
        </table>

        <!-- Modal -->
        <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5" id="exampleModalLabel">Create a new key</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('key.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="exampleInputEmail1" class="form-label">Name</label>
                        <input type="text" name="name" class="form-control" id="exampleInputEmail1" required placeholder="Enter your name" >
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Save</button>
                </div>
            </form>
            </div>
        </div>
        </div>

    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('.copy-btn').forEach(button => {
                button.addEventListener('click', async function() {
                    const textToCopy = this.dataset.key;

                    try {
                        if (navigator.clipboard) {
                            await navigator.clipboard.writeText(textToCopy);
                        } else {
                            const textArea = document.createElement('textarea');
                            textArea.value = textToCopy;
                            document.body.appendChild(textArea);
                            textArea.select();
                            document.execCommand('copy');
                            document.body.removeChild(textArea);
                        }

                        console.log('Text copied:', textToCopy);

                        this.textContent = 'Copied!';
                        setTimeout(() => {
                            this.textContent = 'Copy';
                        }, 1500);

                    } catch (err) {
                        console.error('Copy failed:', err);
                    }
                });
            });
        });

    </script>

</x-app-layout>
