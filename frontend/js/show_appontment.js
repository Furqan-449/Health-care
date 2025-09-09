document.addEventListener("DOMContentLoaded", function () {
  fetch("../database/showappointment.php")
    .then((response) => response.text())
    .then((data) => {
      document.querySelector("#appointment-table tbody").innerHTML = data;
      console.log(data[0][0]);
    })
    .catch((error) => console.error("Error loading appointments:", error));
});
