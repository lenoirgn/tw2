function gererTransparence(event) {
    let checkbox = event.target;
    checkbox.form.bg.disabled = checkbox.checked;
}