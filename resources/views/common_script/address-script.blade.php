<script>
    $(document).ready(function() {
        // Initialize select2 for address fields
        if ($('#state').length && !$('#state').hasClass('select2-hidden-accessible')) {
            $('#state').select2({
                placeholder: "Select a State",
                width: '100%'
            });
            
            // Set Tamil Nadu (state_id 28) as default if no state is selected
            setTimeout(function() {
                var stateVal = $('#state').val();
                if (!stateVal || stateVal === '' || stateVal === null) {
                    $('#state').val('28').trigger('change.select2');
                }
            }, 100);
        }
        
        if ($('#district').length && !$('#district').hasClass('select2-hidden-accessible')) {
            $('#district').select2({
                placeholder: "Select a District",
                width: '100%'
            });
        }
        
        if ($('#city').length && !$('#city').hasClass('select2-hidden-accessible')) {
            $('#city').select2({
                placeholder: "Select a City",
                width: '100%'
            });
        }
        
        if ($('#pincode').length && !$('#pincode').hasClass('select2-hidden-accessible')) {
            $('#pincode').select2({
                placeholder: "Select a Pincode",
                width: '100%'
            });
        }
    });

    const getDistricts = () => {
        let districtID = $('#district').attr('data-selected');
        let stateID = $('#state').val();
        
        // Clear options without destroying select2
        $('#district').empty().append('<option value="">Select a District</option>');
        
        if(stateID){
            // Add loading state
            $('#district').prop('disabled', true).trigger('change.select2');
            
            $.ajax({
                url:"{{route('getDistricts')}}",
                type: 'GET',
                dataType: 'json',
                data: { 'state_id':stateID },
                success: function(response) {
                    $('#district').empty().append('<option value="">Select a District</option>');
                    response.forEach(function(item) {
                        const selected = (item.id == districtID) ? 'selected' : '';
                        $('#district').append('<option ' + selected + ' value="' + item.id + '">' + item.name + '</option>');
                    });
                    $('#district').prop('disabled', false).trigger('change.select2');
                },
                error: function(e, x, settings, exception) {
                    $('#district').prop('disabled', false).trigger('change.select2');
                },
            });
        } else {
            $('#district').trigger('change.select2');
        }
        
        getPincodes();
        getCities();
    }

    const getCities = () => {
        let cityID = $('#city').attr('data-selected');
        let districtID = $('#district').val() ? $('#district').val() : $('#district').data('selected');
        
        // Clear options without destroying select2
        $('#city').empty().append('<option value="">Select a City</option>');
        
        if(districtID){
            // Add loading state
            $('#city').prop('disabled', true).trigger('change.select2');
            
            $.ajax({
                url:"{{route('getCities')}}",
                type: 'GET',
                dataType: 'json',
                data: { 'district_id':districtID },
                success: function(response) {
                    $('#city').empty().append('<option value="">Select a City</option>');
                    response.forEach(function(item) {
                        const selected = (item.id == cityID) ? 'selected' : '';
                        $('#city').append('<option ' + selected + ' value="' + item.id + '" data-pincode="'+item.pincode_id+'">' + item.name + '</option>');
                    });
                    $('#city').prop('disabled', false).trigger('change.select2');
                },
                error: function(e, x, settings, exception) {
                    $('#city').prop('disabled', false).trigger('change.select2');
                },
            });
        } else {
            $('#city').trigger('change.select2');
        }
    }

    const getPincodes = () => {
        let SelectedPincode = $('#pincode').attr('data-selected');
        let districtID = $('#district').val() ? $('#district').val() : $('#district').data('selected');
        
        // Clear options without destroying select2
        $('#pincode').empty().append('<option value="">Select a Pincode</option>');
        
        if(districtID){
            // Add loading state
            $('#pincode').prop('disabled', true).trigger('change.select2');
            
            $.ajax({
                url:"{{route('getPinCodes')}}",
                type: 'GET',
                dataType: 'json',
                data: { 'district_id': districtID },
                success: function(response) {
                    $('#pincode').empty().append('<option value="">Select a Pincode</option>');
                    response.forEach(function(item) {
                        const selected = (item.id == SelectedPincode) ? 'selected' : '';
                        $('#pincode').append('<option ' + selected + ' value="' + item.id + '">' + item.code + '</option>');
                    });
                    $('#pincode').prop('disabled', false).trigger('change.select2');
                },
                error: function(e, x, settings, exception) {
                    $('#pincode').prop('disabled', false).trigger('change.select2');
                },
            });
        } else {
            $('#pincode').trigger('change.select2');
        }
    }

    $('#state').on('change', () => getDistricts());

    $('#district').on('change', () => {
        getCities();
        getPincodes();
    });

    $('#city').on('change', function () {
        const selectedOption = $(this).find(':selected');
        const pincode = selectedOption.data('pincode');
        $('#pincode').val(pincode).trigger('change');
    });
</script>
