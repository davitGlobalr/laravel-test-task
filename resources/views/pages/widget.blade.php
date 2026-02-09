@extends('layouts.app-widget')

@section('content')
    <div class="flex min-h-[calc(100vh-8rem)] items-center justify-center">
        <div class="w-full max-w-2xl space-y-4">
            {{-- Алерты из шаблона (скрыты по умолчанию, показываются через jQuery) --}}
            <div id="widget-alert-success" class="hidden">
                <x-ui.alert variant="success" title="Success" message="" />
            </div>
            <div id="widget-alert-error" class="hidden">
                <x-ui.alert variant="error" title="Error" message="" />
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

            function hideAlertText() {
                $alertSuccess.addClass('hidden');
                $alertError.addClass('hidden');
                $alertError.find('p.text-sm').text('');
                $widgetForm.find('input, textarea').removeClass('border-error-500');
            }

            function showSuccess() {
                hideAlertText();
                $alertSuccess.removeClass('hidden').find('p.text-sm').text('Ticket create successfully.');
                $widgetForm[0].reset();
            }

            function showErrors(errors) {
                hideAlertText();
                var msg = '';
                if (typeof errors === 'string') {
                    msg = errors;
                } else if (errors && typeof errors === 'object') {
                    var list = [];
                    $.each(errors, function(field, messages) {
                        var msgs = Array.isArray(messages) ? messages : [messages];
                        msgs.forEach(function(m) { list.push((field + ': ' + m)); });
                    });
                    msg = list.join(' ');
                }
                if (msg) {
                    $alertError.removeClass('hidden').find('p.text-sm').text(msg);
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
