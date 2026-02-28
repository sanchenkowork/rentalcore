jQuery(document).ready(function($) {
    function calculatePrice() {
        var checkIn = $('input[name="check_in"]').val();
        var checkOut = $('input[name="check_out"]').val();
        var propertyId = $('input[name="property_id"]').val();
        
        if (checkIn && checkOut) {
            $.ajax({
                url: rentalCoreAjax.ajaxurl,
                type: 'POST',
                data: {
                    action: 'calculate_booking_price',
                    property_id: propertyId,
                    check_in: checkIn,
                    check_out: checkOut,
                    nonce: rentalCoreAjax.nonce
                },
                success: function(response) {
                    if (response.success) {
                        $('#rc-total-price').text(response.data.price_formatted);
                    }
                }
            });
        }
    }
    
    $('#rc-booking-form-wc').on('submit', function(e) {
        e.preventDefault();
        
        var bookingData = {
            check_in: $('input[name="check_in"]').val(),
            check_out: $('input[name="check_out"]').val(),
            guests: $('select[name="guests"]').val(),
            property_id: $('input[name="property_id"]').val(),
            // Добавляем контактные данные
            guest_name: $('input[name="guest_name"]').val(),
            guest_phone: $('input[name="guest_phone"]').val(),
            guest_email: $('input[name="guest_email"]').val(),
            guest_message: $('textarea[name="guest_message"]').val()
        };
        
        var productId = $('input[name="booking_product_id"]').val();
        
        // Валидация
        if (!bookingData.check_in || !bookingData.check_out) {
            alert('Пожалуйста, выберите даты заезда и выезда');
            return;
        }

        if (!bookingData.guest_name || !bookingData.guest_phone || !bookingData.guest_email) {
            alert('Пожалуйста, заполните все обязательные поля');
            return;
        }

        if (!productId || productId == '0') {
            alert('Ошибка: товар для бронирования не найден');
            return;
        }
        
        $.ajax({
            url: rentalCoreAjax.ajaxurl,
            type: 'POST',
            data: {
                action: 'add_booking_to_cart',
                product_id: productId,
                booking_data: JSON.stringify(bookingData),
                nonce: rentalCoreAjax.nonce
            },
            beforeSend: function() {
                $('.rc-submit-btn').prop('disabled', true).text('Добавляем в корзину...');
            },
            success: function(response) {
                if (response.success) {
                    window.location.href = response.data.cart_url;
                } else {
                    alert('Ошибка: ' + response.data);
                    $('.rc-submit-btn').prop('disabled', false).text('Забронировать');
                }
            }
        });
    });
    
    $('input[name="check_in"], input[name="check_out"]').on('change', function() {
        calculatePrice();
    });
    
    $('input[name="check_in"]').on('change', function() {
        var checkIn = $(this).val();
        if (checkIn) {
            $('input[name="check_out"]').attr('min', checkIn);
        }
    });
});