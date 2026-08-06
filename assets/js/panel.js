const panel=document.getElementById("rightPanel");

function openPanel(){

    panel.classList.remove("closed");
  
}

function closePanel(){

    panel.classList.add("closed");

}

document.getElementById("closePanel").onclick=closePanel;