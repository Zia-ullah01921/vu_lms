</body>
<script>
    // side bar collabe 
    function toggleSidebar() {
        document.getElementById('sidebar').classList.toggle('collapsed');
    }

    //  Profile picture change logic
    const profilePicInput = document.getElementById('profilePicInput');
    const profilePic = document.getElementById('profilePic');

    profilePicInput.addEventListener('change', function() {
        const file = this.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                profilePic.src = e.target.result;
            };
            reader.readAsDataURL(file);
        }
    });

    // bell icon javascript
    const bell = document.getElementById("bellIcon");

    bell.addEventListener("mouseenter", () => {
        bell.classList.add("vibrating");

        setTimeout(() => {
            bell.classList.remove("vibrating");
        }, 3000); // 3 seconds
    });
</script>

</html>