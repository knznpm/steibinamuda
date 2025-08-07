<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
<script src="https://cdn.tiny.cloud/1/no-api-key/tinymce/6/tinymce.min.js" referrerpolicy="origin"></script>
<script>
    tinymce.init({
        selector: '#content',
        plugins: 'lists link image table code help wordcount',
        toolbar: 'undo redo | blocks | bold italic underline strikethrough | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | link image | table | code | help',
        height: 500,
        menubar: true,
        branding: false,
        promotion: false,
        content_style: 'body { font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif; font-size: 16px; }',
        setup: function(editor) {
            editor.on('change', function() {
                editor.save();
            });
        },
        block_formats: 'Paragraph=p; Heading 2=h2; Heading 3=h3; Heading 4=h4',
        style_formats: [
            { title: 'Bold text', inline: 'b' },
            { title: 'Italic text', inline: 'i' },
            { title: 'Underline text', inline: 'u' },
            { title: 'Strikethrough text', inline: 's' }
        ],
        table_default_styles: {
            'border-collapse': 'collapse',
            'width': '100%'
        },
        table_responsive_width: true,
        table_default_attributes: {
            border: '1'
        }
    });
</script>
</head>
<div class="mb-3">
    <label for="content" class="form-label">Konten</label>
    <textarea class="form-control" id="content" name="content" rows="10" required><?php echo htmlspecialchars($news['content']); ?></textarea>
</div> 