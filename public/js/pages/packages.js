$(document).ready(function () {


    let currentLocale = document.documentElement.lang || 'en';

    function escapeHtml(value) {
        return $('<div>').text(value ?? '').html();
    }

    function translated(value) {
        if (value && typeof value === 'object') {
            return value[currentLocale] || '';
        }

        return value || '';
    }

    function loadPackageDetails(packageId) {
        var selectedPackageData = packagesData.find(pkg => pkg.id == packageId);
        if (!selectedPackageData) {
            console.error('Package not found!');
            return;
        }

        let packageName = translated(selectedPackageData.name);
        let featuresHtml = ` <div class="item">
                <h6>${escapeHtml(packageName)}</h6>
                <input hidden name="package-base-price" id="package-base-price" data-base-price="${selectedPackageData.base_price}" value="${selectedPackageData.base_price}"/>
                <h3 class="text-gold total-price">
                  ${Number(selectedPackageData.base_price).toFixed(2)}<span class="fs-6 fw-lighter"> ${escapeHtml(window.currencyLabel || 'SAR')}</span>
                </h3>
              </div>`;
        selectedPackageData.features.forEach(function (feature) {
            let featureName = translated(feature.name);
            const defaultFeature = Boolean(Number(feature.pivot.is_default));
            featuresHtml += `
                <div class="item">
                <div class="d-flex gap-2">
                  <input
                    type="checkbox"
                    class="feature-checkbox"
                    data-price="${feature.price}"
                    ${defaultFeature ? 'checked disabled' : ''}
                    name="features[]"
                    value="${feature.id}"
                    id="feature_${feature.id}">
                <label for="feature_${feature.id}">${escapeHtml(featureName)}</label>
                ${defaultFeature ? `<input type="hidden" name="features_quantity[${feature.id}]" value="1">` : `<input type="number" class="feature-quantity" name="features_quantity[${feature.id}]" value="1" min="1" max="99" aria-label="${escapeHtml(window.quantityLabel || 'Quantity')}: ${escapeHtml(featureName)}" disabled>`}
                </div>
                <div>
                  <h6 class="text-gold">
                    ${Number(feature.price).toFixed(2)}<span class="fw-lighter"> ${escapeHtml(window.currencyLabel || 'SAR')} ${escapeHtml(window.perUnitLabel || '')}</span>
                  </h6>
                </div>
              </div>
            `;
        });
        $('.features-list').html(featuresHtml);
        calculateTotal(parseFloat(selectedPackageData.base_price) || 0);

    }


    $('.btn-choose-package').click(function () {
        var packageId = $(this).data('package-id');

        if ($(this).hasClass('active')) {
            $(this).removeClass('active');
            $('#selectedPackageId').val('');
            $('#nextBtn').hide();
            $('.features-list').html('');
        } else {
            $('.btn-choose-package').removeClass('active');
            $(this).addClass('active');
            $('#selectedPackageId').val(packageId);
            $('#nextBtn').show();

            loadPackageDetails(packageId);
        }
    });


    $(document).on('change', '.feature-checkbox', function () {
        $(this).closest('.item').find('.feature-quantity').prop('disabled', !this.checked);
        let basePrice = parseFloat($('#package-base-price').data('base-price')) || 0;
        calculateTotal(basePrice);

    });

    $(document).on('input change', '.feature-quantity', function () {
        let basePrice = parseFloat($('#package-base-price').data('base-price')) || 0;
        calculateTotal(basePrice);
    });

    function calculateTotal(basePrice) {
        let total = parseFloat(basePrice) || 0;

        $('.feature-checkbox:checked').each(function () {
            const featurePrice = parseFloat($(this).data('price')) || 0;
            const quantity = parseInt($(this).closest('.item').find('.feature-quantity').val() || 1, 10);
            total += featurePrice * quantity;
        });

        $('.total-price').text(total.toFixed(2) + ' ' + (window.currencyLabel || 'SAR'));
    }


    function validateField(element) {
        let inputType = element.attr('type');
        let isValidInput = true;

        if (inputType === 'checkbox' || inputType === 'radio') {
            if (!$('[name="' + element.attr('name') + '"]:checked').length) {
                isValidInput = false;
            }
        } else if (inputType === 'file') {
            if (!element.get(0).files.length) {
                isValidInput = false;
            }
        } else {
            if (!element.val()) {
                isValidInput = false;
            }
        }

        if (isValidInput) {
            element.removeClass('is-invalid').addClass('is-valid');
        } else {
            element.removeClass('is-valid').addClass('is-invalid');
        }

        return isValidInput;
    }

    $('#nextBtn').click(function (e) {
        if (currentTab === $(".tab").length - 1) {
            e.preventDefault();

            let selectedPackage = $('#selectedPackageId').val();
            let isValid = true;

            if (!selectedPackage) {
                toastr.error('Please select a package first!');
                isValid = false;
            }

            $('.form-packages-section [required]').each(function () {
                if (!validateField($(this))) {
                    isValid = false;
                }
            });

            if (!isValid) {
                $('#nextBtn').prop('disabled', true);
                toastr.error('Please fill all required questions.');
                return;
            } else {
                $('#nextBtn').prop('disabled', false);

            }
        } else {
            $('#nextBtn').prop('disabled', false);
        }
    });

    $('.form-packages-section [required]').on('input change', function () {
        validateField($(this));
    });


});
