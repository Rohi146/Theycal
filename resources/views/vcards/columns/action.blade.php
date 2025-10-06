<div class="action-btn option d-flex align-items-center text-center">
    <a href="{{ route('vcards.edit', $row->id) }}" title="{{ __('messages.common.edit') }}" class="btn p-1 fs-3">
        <i class="fa-solid fa-pen-to-square text-primary"></i>
    </a>
    <div class="dropdown">
        <button class="btn btn-sm dropdown-toggle hide-arrow" type="button" id="dropdownMenuButton1"
            data-bs-toggle="dropdown" aria-expanded="false">
            <i class="fa-solid fa-ellipsis-vertical text-center text-primary fs-4"></i>
        </button>
        <ul class="dropdown-menu px-2" aria-labelledby="dropdownMenuButton1">
        <li>
                <div class="qr-code-image d-none" data-id="{{ $row->id }}" data-vcard-name="{{ $row->name }}">
                    {!! QrCode::size($row->qr_code_download_size)->format('svg')->generate(route('vcard.show', ['alias' => $row->url_alias])) !!}
                </div>

                <!-- ✅ Pass vCard name using data attribute -->
                <a title="{{ __('messages.vcard.qr_code') }}"
   class="d-flex align-items-center btn p-1 fs-6 vcard-qr-code-btn"
   data-id="{{ $row->id }}"
   data-vcard-name="{{ $row->name }}"
   download="{{ Str::slug($row->name, '_') }}_qr_code.png"
   href="javascript:void(0)">
    <i class="fa-solid fa-qrcode text-info me-2 fs-4"></i>
    <span>{{ __('messages.vcard.qr_code') }}</span>
</a>


            </li>

            <li>
                <a title="{{ __('messages.vcard.download_vcard') }}" href="{{ route('add-contact', $row->id) }}"
                    class="btn p-1 fs-6 d-flex align-items-center" data-turbo="false">
                    <i class="fas fa-download text-info fs-4 me-2"></i>&nbsp;{{ __('messages.vcard.download_vcard') }}
                </a>
            </li>

            <li>
                @if (route('enquiry.index', $row->id))
                    <a title="{{ __('messages.enquiry') }}" href="{{ route('enquiry.index', $row->id) }}"
                        class="btn p-1 fs-6 d-flex align-items-center">
                        <i
                            class="fa-solid fa-clipboard-question text-info fs-4 me-2"></i>&nbsp;{{ __('messages.contact_us.inquries') }}
                    </a>
                @endif
            </li>
            @if (checkTotalVcard())
                <li>
                    <a href="javascript:void(0)" class="duplicate-vcard-btn btn p-1 fs-6 d-flex align-items-center"
                        data-id="{{ $row->id }}" title="{{ __('messages.vcard.duplicate_vcard') }}">
                        <i
                            class="fa-solid fa-copy text-secondary fs-4 me-2"></i>&nbsp;{{ str_replace('!', '', __('messages.vcard.duplicate_vcard')) }}
                    </a>
                    </a>
                </li>
            @endif
            <li>
                <a href="javascript:void(0)" data-id="{{ $row->id }}" title="{{ __('messages.common.delete') }}"
                    class="btn p-1 fs-6 d-flex align-items-center text-danger  vcard_delete-btn">
                    <i class="fa-solid fa-trash fs-4 me-2"></i>&nbsp;{{ __('messages.common.delete') }}
                </a>
            </li>
        </ul>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.vcard-qr-code-btn').forEach(function (btn) {
        btn.addEventListener('click', function (e) {
            e.preventDefault();

            const id = this.getAttribute('data-id');
            const vcardName = this.getAttribute('data-vcard-name') || 'vcard';
            const sanitizedVcardName = vcardName.replace(/\s+/g, '_').replace(/[^\w\-]/g, '');

            const qrContainer = document.querySelector(`#qr-code-${id} svg`);

            if (!qrContainer) {
                console.error("QR code SVG not found.");
                return;
            }

            const svgData = new XMLSerializer().serializeToString(qrContainer);
            const svgBlob = new Blob([svgData], { type: "image/svg+xml;charset=utf-8" });
            const url = URL.createObjectURL(svgBlob);

            const img = new Image();
            img.src = url;

            img.onload = function () {
                const canvas = document.createElement("canvas");
                const padding = 20;
                const textHeight = 30;

                canvas.width = img.width;
                canvas.height = img.height + padding + textHeight;

                const context = canvas.getContext("2d");

                // Optional white background
                context.fillStyle = "#fff";
                context.fillRect(0, 0, canvas.width, canvas.height);

                context.drawImage(img, 0, 0);

                // Draw vCard name
                context.fillStyle = "#000";
                context.font = "600 18px 'Segoe UI', sans-serif";
                context.textAlign = "center";
                context.fillText(vcardName, canvas.width / 2, img.height + padding + 10);

                const pngUrl = canvas.toDataURL("image/png");

                const link = document.createElement("a");
                link.href = pngUrl;
                link.download = `${sanitizedVcardName}_qr_code.png`;
                link.click();

                URL.revokeObjectURL(url);
            };
        });
    });
});
</script>
