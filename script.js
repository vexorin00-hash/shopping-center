function searchProduct() {
    let product = document.getElementById("search").value;

    if (product.trim() === "") {
        alert("Please enter a product name!");
    } else {
        alert("Searching for: " + product);
    }
}




function toggleFavorite(button) {
    button.classList.toggle("active");

    let icon = button.querySelector("i");

    if (button.classList.contains("active")) {
        icon.classList.remove("fa-regular");
        icon.classList.add("fa-solid");
    } else {
        icon.classList.remove("fa-solid");
        icon.classList.add("fa-regular");
    }
}

function toggleSave(button) {
    button.classList.toggle("active");

    if (button.classList.contains("active")) {
        button.innerHTML =
        '<i class="fa-solid fa-bookmark"></i> Saved';
    } else {
        button.innerHTML =
        '<i class="fa-regular fa-bookmark"></i> Save';
    }
}



/* CREATE LIKE AND SAVE COUNTERS */

document.querySelectorAll(".fav-btn, .save-btn").forEach(button => {

    let wrapper = document.createElement("div");
    wrapper.className = "reaction-counter";

    let counter = document.createElement("span");
    counter.className = "reaction-count";
    counter.textContent = button.classList.contains("fav-btn")
        ? "0 likes"
        : "0 saves";

    button.parentNode.insertBefore(wrapper, button);

    wrapper.appendChild(button);
    wrapper.appendChild(counter);

});


/* LIKE FUNCTION */

function toggleFavorite(button) {

    let count = button.closest(".reaction-counter")
                      .querySelector(".reaction-count");

    let number = Number(count.dataset.count || 0);

    button.classList.toggle("active");

    let icon = button.querySelector("i");

    if (button.classList.contains("active")) {

        number++;

        icon.classList.remove("fa-regular");
        icon.classList.add("fa-solid");

    } else {

        number--;

        icon.classList.remove("fa-solid");
        icon.classList.add("fa-regular");

    }

    count.dataset.count = number;

    count.textContent = number +
        (number === 1 ? " like" : " likes");
}


/* SAVE FUNCTION */

function toggleSave(button) {

    let count = button.closest(".reaction-counter")
                      .querySelector(".reaction-count");

    let number = Number(count.dataset.count || 0);

    button.classList.toggle("active");

    if (button.classList.contains("active")) {

        number++;

        button.innerHTML =
            '<i class="fa-solid fa-bookmark"></i> Saved';

    } else {

        number--;

        button.innerHTML =
            '<i class="fa-regular fa-bookmark"></i> Save';

    }

    count.dataset.count = number;

    count.textContent = number +
        (number === 1 ? " save" : " saves");
}