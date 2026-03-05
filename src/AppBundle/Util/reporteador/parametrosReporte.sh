parametrosReporte=$1
pathReporteador=$2
curl --http1.1 -G --header "accept:application/json" --data $parametrosReporte --connect-timeout 10 --url $pathReporteador
