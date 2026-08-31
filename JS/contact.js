document.addEventListener("DOMContentLoaded", function () {

    const form = document.getElementById("contactForm");

    form.addEventListener("submit", function (e) {
        e.preventDefault();

        let formData = new FormData(form);

        fetch("save.php", {
            method: "POST",
            body: formData
        })
        .then(res => res.json())
        .then(data => {

            let msg = document.getElementById("responseMsg");

            if (data.status === "success") {
                msg.style.color = "green";
                msg.innerHTML = data.message;

                form.reset();
            } else {
                msg.style.color = "red";
                msg.innerHTML = data.message;
            }

        })
        .catch(error => {
            document.getElementById("responseMsg").innerHTML = "Server error!";
        });

    });

});