@extends('layouts.app-widget')

@section('content')
    <div class="flex min-h-[calc(100vh-8rem)] items-center justify-center">
        <div class="w-full max-w-2xl space-y-4">
            <div id="widget-alert-success" class="hidden">
                <x-ui.alert variant="success" title="Success">
                    <p class="text-sm text-gray-500 dark:text-gray-400"></p>
                </x-ui.alert>
            </div>
            <div id="widget-alert-error" class="hidden">
                <x-ui.alert variant="error" title="Form Validation Failed">
                    <ul id="widget-alert-error-list" class="text-sm text-gray-500 dark:text-gray-400 list-disc list-inside space-y-1"></ul>
                </x-ui.alert>
            </div>

            <x-form.form-elements.default-inputs formId="widget-ticket-form" :apiNames="true" />
        </div>
    </div>

    <script>
        window.widgetApiUrl = @json(url('/api/tickets/store'));
    </script>
@endsection

@push('scripts')
    <script src="https://code.jquery.com/jquery-3.7.1.min.js" crossorigin="anonymous"></script>
    <script>
        (function($) {
            var $widgetForm = $('#widget-ticket-form');
            var $alertSuccess = $('#widget-alert-success');
            var $alertError = $('#widget-alert-error');
            var $formBtn = $widgetForm.find('button[type="submit"]');
            var $loading = $('<span class="widget-loading text-sm text-gray-500 ml-3">Send...</span>');

            var $alertErrorList = $('#widget-alert-error-list');

            function hideAlertText() {
                $alertSuccess.addClass('hidden');
                $alertError.addClass('hidden');
                $alertErrorList.empty();
                $widgetForm.find('input, textarea').removeClass('border-red-500');
            }

            function showSuccess() {
                hideAlertText();
                $alertSuccess.removeClass('hidden').find('p.text-sm').text('Ticket created successfully.');
                $widgetForm[0].reset();
            }

            function showErrors(errors) {
                hideAlertText();
                var items = [];
                if (typeof errors === 'string') {
                    items = [errors];
                } else if (errors && typeof errors === 'object') {
                    $.each(errors, function(field, messages) {
                        var msgs = Array.isArray(messages) ? messages : [messages];
                        msgs.forEach(function(m) { items.push((field + ': ' + m)); });
                    });
                }
                if (items.length) {
                    items.forEach(function(text) {
                        $alertErrorList.append($('<li></li>').text(text));
                    });
                    $alertError.removeClass('hidden');
                }
            }

            $widgetForm.on('submit', function(e) {
                e.preventDefault();
                hideAlertText();

                var formData = new FormData(this);
                $formBtn.prop('disabled', true);
                $formBtn.after($loading);

                $.ajax({
                    url: window.widgetApiUrl,
                    type: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                })
                .done(function() {
                    showSuccess();
                })
                .fail(function(xhr) {
                    if (xhr.status === 422 && xhr.responseJSON) {
                        var data = xhr.responseJSON;
                        showErrors(data.errors || data.message || 'Validation error.');
                    } else {
                        showErrors(xhr.responseJSON && xhr.responseJSON.message ? xhr.responseJSON.message : ('Error: ' + (xhr.statusText || xhr.status)));
                    }
                })
                .always(function() {
                    $formBtn.prop('disabled', false);
                    $('.widget-loading').remove();
                });
            });
        })(jQuery);
    </script>
@endpush
