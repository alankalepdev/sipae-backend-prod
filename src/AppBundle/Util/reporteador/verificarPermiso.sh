parametrosReporte=$1
pathReporteador=$2
curl  -G --header "accept:application/json" --data $parametrosReporte --connect-timeout 60 --url $pathReporteador
#-s -o /dev/null -I -w "%{http_code}"