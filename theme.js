document.addEventListener("DOMContentLoaded", function(){

    const btn =
    document.getElementById("toggleTheme");

    // CEK THEME TERSIMPAN
    if(localStorage.getItem("theme") === "light"){

        document.body.classList.add("light-mode");

        if(btn){
            btn.innerHTML = "🌙 Dark";
        }

    }

    // TOGGLE
    if(btn){

        btn.onclick = function(){

            document.body.classList.toggle("light-mode");

            if(document.body.classList.contains("light-mode")){

                localStorage.setItem("theme","light");

                btn.innerHTML = "🌙 Dark";

            }else{

                localStorage.setItem("theme","dark");

                btn.innerHTML = "☀️ Light";

            }

        }

    }

});