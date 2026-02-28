jQuery(document).ready(function($) {
    // Tabs
    $('.rc-tab-button').on('click', function() {
        $('.rc-tab-button').removeClass('active');
        $('.rc-tab-content').removeClass('active');
        $(this).addClass('active');
        $('#' + $(this).data('tab') + '-tab').addClass('active');
    });
    
    // Simple Gallery
    $('#rc_add_gallery_images').on('click', function() {
        const frame = wp.media({
            multiple: true,
            library: { type: 'image' }
        });
        
        frame.on('select', function() {
            const attachments = frame.state().get('selection');
            const $preview = $('#rc_gallery_preview');
            const $field = $('#rc_gallery_ids');
            let currentIds = $field.val() ? $field.val().split(',') : [];
            
            $preview.find('p').remove();
            
            attachments.each(function(attachment) {
                const attachmentId = attachment.id;
                
                if (!currentIds.includes(attachmentId.toString())) {
                    currentIds.push(attachmentId);
                    
                    // Используем WordPress функцию для получения URL
                    const imageUrl = attachment.attributes.sizes && attachment.attributes.sizes.thumbnail 
                        ? attachment.attributes.sizes.thumbnail.url 
                        : attachment.attributes.url;
                    
                    $preview.append(
                        '<div class="rc-gallery-item" data-id="' + attachmentId + '">' +
                        '<img src="' + imageUrl + '">' +
                        '<button type="button" class="rc-remove-image">×</button>' +
                        '</div>'
                    );
                }
            });
            
            $field.val(currentIds.join(','));
        });
        
        frame.open();
    });
    
    // Remove image
    $(document).on('click', '.rc-remove-image', function() {
        const $item = $(this).closest('.rc-gallery-item');
        const imageId = $item.data('id');
        const $field = $('#rc_gallery_ids');
        let currentIds = $field.val() ? $field.val().split(',') : [];
        
        currentIds = currentIds.filter(id => id !== imageId.toString());
        $field.val(currentIds.join(','));
        $item.remove();
        
        if (currentIds.length === 0) {
            $('#rc_gallery_preview').html('<p>Нет изображений</p>');
        }
    });
});