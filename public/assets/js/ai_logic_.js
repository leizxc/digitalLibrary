function sendMessage(){
    let text = document.getElementById("prompt").value;

    let formData = new FormData();
    formData.append("text", text);

    fetch("ai_logic.php", {
        method: "POST",
        body: formData
    })
    .then(res => res.json())
    .then(data => {
        if (data.error) {
            document.getElementById("result").innerHTML = data.error;
            console.log(data);
        } else {
            document.getElementById("result").innerHTML = data.reply;
        }
    });
}