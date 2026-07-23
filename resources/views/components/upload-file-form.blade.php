<form class="mt-6" method="POST" action='{{ route('upload.file') }}' enctype="multipart/form-data">
    @csrf
    @method('POST')
    <div class="mb-5">
        <label for="title" class="block mb-2.5 text-sm font-medium text-heading">Title</label>
        <input type="text" id="title" name="title"
            class="bg-neutral-secondary-medium border border-default-medium text-heading text-sm rounded-base focus:ring-brand focus:border-brand block w-full px-3 py-2.5 shadow-xs placeholder:text-body"
            placeholder="Sinagtala" required />
    </div>
    <div class="mb-5">
        <label for="description" class="block mb-2.5 text-sm font-medium text-heading">Description</label>
        <textarea id="description" name="description" rows="4" class="bg-neutral-secondary-medium border border-default-medium text-heading text-sm rounded-base focus:ring-brand focus:border-brand block w-full p-3.5 shadow-xs placeholder:text-body" 
        placeholder="Ang butuin na umiilaw..."></textarea>
    </div>
    <div class="mb-5">
        <label for="category" class="block mb-2.5 text-sm font-medium text-heading">Category</label>
        <select id="category" name="category" class="block w-full px-3 py-2.5 bg-neutral-secondary-medium border border-default-medium text-heading text-sm rounded-base focus:ring-brand focus:border-brand shadow-xs placeholder:text-body">
            <option selected disabled>Choose category</option>
            <option value="image">Image</option>
            <option value="document">Document</option>
            <option value="pdf">PDF</option>
        </select>
    </div>
    <div class="mb-5">
        <label for="file_input" class="block mb-2.5 text-sm font-medium text-heading">Upload file</label>
        <input class="cursor-pointer bg-neutral-secondary-medium border border-default-medium text-heading text-sm rounded-base focus:ring-brand focus:border-brand block w-full shadow-xs 
        placeholder:text-body" name="file_input" id="file_input" type="file">
    </div>
    <button type="submit"
        class="box-border text-white bg-blue-400 border hover:bg-brand-strong focus:ring-4 focus:ring-brand-medium shadow-xs font-medium leading-5 rounded-base text-sm px-4 py-2.5 focus:outline-none">Submit</button>
</form>
