<!DOCTYPE html>
<html lang="en" class="h-full bg-gray-50">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Error — ClinicOS')</title>
    <style>
        *,:after,:before{--tw-border-spacing-x:0;--tw-border-spacing-y:0;--tw-translate-x:0;--tw-translate-y:0;--tw-rotate:0;--tw-skew-x:0;--tw-skew-y:0;--tw-scale-x:1;--tw-scale-y:1;--tw-pan-x: ;--tw-pan-y: ;--tw-pinch-zoom: ;--tw-scroll-snap-strictness:proximity;--tw-gradient-from-position: ;--tw-gradient-via-position: ;--tw-gradient-to-position: ;--tw-ordinal: ;--tw-slashed-zero: ;--tw-numeric-figure: ;--tw-numeric-spacing: ;--tw-numeric-fraction: ;--tw-ring-inset: ;--tw-ring-offset-width:0px;--tw-ring-offset-color:#fff;--tw-ring-color:rgba(59,130,246,.5);--tw-ring-offset-shadow:0 0 #0000;--tw-ring-shadow:0 0 #0000;--tw-shadow:0 0 #0000;--tw-shadow-colored:0 0 #0000;--tw-blur: ;--tw-brightness: ;--tw-contrast: ;--tw-grayscale: ;--tw-hue-rotate: ;--tw-invert: ;--tw-saturate: ;--tw-sepia: ;--tw-drop-shadow: ;--tw-backdrop-blur: ;--tw-backdrop-brightness: ;--tw-backdrop-contrast: ;--tw-backdrop-grayscale: ;--tw-backdrop-hue-rotate: ;--tw-backdrop-invert: ;--tw-backdrop-opacity: ;--tw-backdrop-saturate: ;--tw-backdrop-sepia: ;--tw-backdrop-drop-shadow: ;--tw-backdrop-blur: ;--tw-backdrop-brightness: ;--tw-backdrop-contrast: ;--tw-backdrop-grayscale: ;--tw-backdrop-hue-rotate: ;--tw-backdrop-invert: ;--tw-backdrop-opacity: ;--tw-backdrop-saturate: ;--tw-backdrop-sepia: }.bg-gray-50{background-color:#F9FAFB}.h-full{height:100%}.flex{display:flex}.items-center{align-items:center}.justify-center{justify-content:center}.px-6{padding-left:24px;padding-right:24px}.text-center{text-align:center}.max-w-md{max-width:448px}.mx-auto{margin-left:auto;margin-right:auto}.mb-6{margin-bottom:24px}.mb-2{margin-bottom:8px}.mb-8{margin-bottom:32px}.rounded-2xl{border-radius:16px}.bg-red-100{background-color:#FEE2E2}.bg-yellow-100{background-color:#FEF3C7}.bg-blue-100{background-color:#DBEAFE}.bg-gray-100{background-color:#F3F4F6}.w-16{width:64px}.h-16{height:64px}.w-8{width:32px}.h-8{height:32px}.text-red-600{color:#DC2626}.text-yellow-600{color:#D97706}.text-blue-600{color:#2563EB}.text-gray-600{color:#4B5563}.text-2xl{font-size:24px;line-height:32px}.font-bold{font-weight:700}.text-gray-900{color:#111827}.text-gray-500{color:#6B7280}.text-xs{font-size:12px;line-height:16px}.text-gray-400{color:#9CA3AF}.inline-flex{display:inline-flex}.px-4{padding-left:16px;padding-right:16px}.py-2{padding-top:8px;padding-bottom:8px}.bg-blue-600{background-color:#2563EB}.text-white{color:#fff}.text-sm{font-size:14px;line-height:20px}.font-medium{font-weight:500}.rounded-lg{border-radius:8px}.hover\\:bg-blue-700:hover{background-color:#1D4ED8}.transition-colors{transition-property:color,background-color,border-color,text-decoration-color,fill,stroke;transition-timing-function:cubic-bezier(.4,0,.2,1);transition-duration:.15s}.no-underline{text-decoration:none}
    </style>
</head>
<body class="h-full flex items-center justify-center px-6">
    <div class="text-center max-w-md">
        <div class="w-16 h-16 rounded-2xl flex items-center justify-center mx-auto mb-6 @yield('icon-bg', 'bg-red-100')">
            @yield('icon')
        </div>
        <h1 class="text-2xl font-bold text-gray-900 mb-2">@yield('heading')</h1>
        <p class="text-gray-500 mb-8">@yield('message')</p>
        @yield('action')
    </div>
</body>
</html>
