// Ariela Raditya Fadlur Rahman
// 41523010179
document.addEventListener("DOMContentLoaded", function() {
    const basket = document.getElementById("basket");
    const basketStat = document.getElementById("basketstat");
    const images = document.querySelectorAll("img");
    const changeTextBtn = document.getElementById("chtext");
    const changeBgBtn = document.getElementById("bccol");
    const body = document.getElementById("bd");

    images.forEach(img => {
        img.addEventListener("click", function() {
            const clone = img.cloneNode();
            clone.style.width = "100px";
            clone.style.cursor = "pointer";
            basket.appendChild(clone);
            updateBasketCount();

            clone.addEventListener("click", function() {
                basket.removeChild(clone);
                updateBasketCount();
            });
        });
    });

    function updateBasketCount() {
        const count = basket.getElementsByTagName("img").length;
        basketStat.textContent = `The flower basket currently contains ${count} flowers.`;
    }

    function showColorPicker(title, applyCallback, isBgPicker = false) {
        const popup = document.createElement("div");
        popup.style.position = "fixed";
        popup.style.top = "40%";
        popup.style.left = "50%";
        popup.style.transform = "translate(-50%, -50%)";
        popup.style.padding = "20px";
        popup.style.background = "white";
        popup.style.border = "2px solid black";
        popup.style.borderRadius = "10px";
        popup.style.textAlign = "center";
        popup.style.zIndex = "9999";

        const heading = document.createElement("p");
        heading.textContent = title;

        const colorInput = document.createElement("input");
        colorInput.type = "color";

        if (isBgPicker) {
            colorInput.addEventListener("input", function() {
                popup.style.backgroundColor = colorInput.value;
            });
        }

        const submitBtn = document.createElement("button");
        submitBtn.textContent = "Apply";

        const cancelBtn = document.createElement("button");
        cancelBtn.textContent = "Cancel";
        cancelBtn.style.marginLeft = "10px";

        submitBtn.onclick = function() {
            const color = colorInput.value;
            applyCallback(color);
            document.body.removeChild(popup);
        };

        cancelBtn.onclick = function() {
            document.body.removeChild(popup);
        };

        popup.appendChild(heading);
        popup.appendChild(colorInput);
        popup.appendChild(document.createElement("br"));
        popup.appendChild(submitBtn);
        popup.appendChild(cancelBtn);
        document.body.appendChild(popup);
    }

    changeTextBtn.addEventListener("click", function() {
        showColorPicker("Pick a text color", function(color) {
            document.querySelector("h1").style.color = color;
            document.getElementById("text1").style.color = color;
        });
    });

    changeBgBtn.addEventListener("click", function() {
        showColorPicker("Pick a background color", function(color) {
            body.style.backgroundColor = color;
        }, true); 
    });
});

