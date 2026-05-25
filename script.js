document.addEventListener("DOMContentLoaded", () => {
    // If your inputs are inside a <form> element
    const mainForm = document.getElementById("movieForm"); // or your specific form ID
    if (mainForm) {
        mainForm.reset();
    }

    // Or clear specific text inputs and container divs manually
    document.getElementById("movieInput").value = "";
    
    const detailsContainer = document.getElementById("movieDetails");
    if (detailsContainer) {
        detailsContainer.innerHTML = ""; // Clears out the old review/movie data
    }
});