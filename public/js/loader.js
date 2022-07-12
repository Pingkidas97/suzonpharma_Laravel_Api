function loader(){
    var div = createHtmlElement({tag:"div",className:'loaderBackground'});
    let xmlns = "http://www.w3.org/2000/svg";

    let svgFirst = document.createElementNS(xmlns, 'svg');
    div.appendChild(svgFirst);
    document.getElementsByTagName("body")[0].appendChild(div);
}
