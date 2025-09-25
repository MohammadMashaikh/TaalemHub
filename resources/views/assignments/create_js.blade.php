




@section('custom-js')

<script>

    $('#add-attachment-btn').on("click", function () {
       let attachmentIndex = {{ count(old('attachments', [[]])) }};
       const container = $('#attachments-container');

        let html = `
        <div class="attachment-row row mb-4 mt-4">
            <div class="col-md-5">
                <input type="text" name="attachments[${attachmentIndex}][name]" class="form-control" placeholder="Attachment name" value="{{ $attachment['name'] ?? '' }}" />
            </div>
            <div class="col-md-5">
                <input type="file" name="attachments[${attachmentIndex}][file]" class="form-control" />
            </div>
            <div class="col-md-2">
                <button type="button" class="btn btn-danger btn-sm mt-2 remove-attachment-btn">
                    Remove
                </button>
            </div>
        </div>
        `;

        container.append(html);
        attachmentIndex++;

    $(document).on('click', '.remove-attachment-btn', function () {
        $(this).closest('.attachment-row').remove();
    });


    });

</script>



@endsection

