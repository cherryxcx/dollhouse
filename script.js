document.getElementById('joinButton').addEventListener('click', function () {
    const button = this;
    const communityName = 'Goth'; // Replace with dynamic value if needed
    const action = button.textContent === "Join ;)" ? "join" : "leave";

    fetch('join_community.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: `community_name=${encodeURIComponent(communityName)}&action=${action}`
    })
    .then(response => response.text())
    .then(data => {
        if (data === "joined") {
            button.textContent = "Joined";
            alert("You've joined the Goth community!");
        } else if (data === "left") {
            button.textContent = "Join ;)";
            alert("You've left the Goth community.");
        } else {
            alert("An error occurred. Please try again.");
        }
    })
    .catch(error => {
        console.error('Error:', error);
    });
});