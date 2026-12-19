function doRegister() {
    var username = document.getElementById("username").value;
    var password = document.getElementById("password").value;
    var data = {
        'username': username,
        'password': password
    }

    if (!username || !password) {
        alert("Error, there are empty placers!")
    } else {
        fetch("/register",
            {
                method: 'POST',
                headers: {
                    "Content-type": "application/json",
                    "Accept": "application/json"
                },
                body: JSON.stringify(data)
            }
        ).then((data) => data.json()).then((data) => {
            if (data.success) {
                alert(data.message);
                document.location = "/login?msg=User registered successfully!";
            } else {
                alert(data.message);
            }
        }).catch((error) => {
            console.log('Error');
            alert("Error, please check the console for more information.");
        });
    }
}