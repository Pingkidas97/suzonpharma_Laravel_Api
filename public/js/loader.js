function loader(){
    var div = createHtmlElement({tag:"div",className:'loaderBackground'});
    let xmlns = "http://www.w3.org/2000/svg";

    let svgFirst = document.createElementNS(xmlns, 'svg');
    svgFirst.setAttribute("width", "120");
    svgFirst.setAttribute("height", "120");
    svgFirst.setAttribute("class", "progress-ring clockwiseSpin ring1");
        let circleFirst = document.createElementNS(xmlns, 'circle');
        circleFirst.setAttribute("stroke", "#ff0000");
        circleFirst.setAttribute("stroke-width", "4");
        circleFirst.setAttribute("fill", "transparent");
        circleFirst.setAttribute("stroke-dasharray", "280");
        circleFirst.setAttribute("cx", "60");
        circleFirst.setAttribute("cy", "60");
        circleFirst.setAttribute("r", "56");
        svgFirst.appendChild(circleFirst);
    div.appendChild(svgFirst);
    document.getElementsByTagName("body")[0].appendChild(div);
}
