const eyeBase = '<svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2"><path d="M2 12s4-7 10-7 10 7 10 7-4 7-10 7-10-7-10-7z"/><circle cx="12" cy="12" r="3"/>';
const eyeIcon = eyeBase + '</svg>';
const eyeOffIcon = eyeBase + '<path d="M3 3l18 18"/></svg>';

document.querySelectorAll('input[type="password"]').forEach(function (input) {
    const wrapper = document.createElement('div');
    wrapper.style.position = 'relative';
    input.parentNode.insertBefore(wrapper, input);
    wrapper.appendChild(input);

    input.style.width = '100%';
    input.style.boxSizing = 'border-box';
    input.style.paddingRight = '44px';
    const inputStyle = window.getComputedStyle(input);
    ['height', 'padding', 'border', 'borderRadius', 'fontSize', 'fontFamily', 'backgroundColor', 'color', 'margin'].forEach(function (property) {
        input.style[property] = inputStyle[property];
    });

    const button = document.createElement('button');
    button.type = 'button';
    button.innerHTML = eyeIcon;
    button.title = 'Lihat sandi';
    button.style.cssText = 'position:absolute; right:8px; top:50%; transform:translateY(-50%); background:none; border:none; color:#6b7280; cursor:pointer; display:flex;';

    button.addEventListener('click', function () {
        const isHidden = input.type === 'password';

        input.type = isHidden ? 'text' : 'password';
        button.innerHTML = isHidden ? eyeOffIcon : eyeIcon;
        button.title = isHidden ? 'Sembunyikan sandi' : 'Lihat sandi';
    });

    wrapper.appendChild(button);
});