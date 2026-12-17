
// MediFind Website

document.addEventListener("DOMContentLoaded", function () {

    console.log("MediFind Website is running successfully!");

    const searchInput = document.querySelector(
        '.medicine-search input'
    );

    const searchForm = document.querySelector(
        '.medicine-search'
    );

    searchForm.addEventListener("submit", function (event) {

        if (searchInput.value.trim() === "") {
            event.preventDefault();
            alert("Please enter a medicine name.");
        }

    });

});
