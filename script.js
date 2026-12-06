function searchProduct() {
    const input = document.getElementById("search");
    const product = input.value.trim();

    if (!product) {
        alert("Please enter a product name!");
        input.focus();
        return;
    }

    alert("Searching for: " + product);
}

