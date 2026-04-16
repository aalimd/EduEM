URLS=(
"https://www.moh.gov.sa/en/healthawareness/pilgrims-health/pages/health-tips-for-some-patients-during-hajj.aspx"
"https://www.moh.gov.sa/HealthAwareness/Pilgrims-Health/Documents/Hajj-Health-Requirements-English-language.pdf"
"https://www.cdc.gov/yellow-book/hcp/africa-middle-east/saudi-arabia-hajj-and-umrah-pilgrimages.html"
"https://www.moh.gov.sa/en/Ministry/MediaCenter/News/Pages/News-2025-06-3-003.aspx"
"https://www.moh.gov.sa/en/Hajj1432/DataCenter/Articles/Pages/General-Tips-for-Hajj-Pilgrims.aspx"
"https://www.moh.gov.sa/en/HealthAwareness/Pilgrims_Health/Pages/Thermal-injuries-during-Hajj.aspx"
)

for url in "${URLS[@]}"; do
    STATUS=$(curl -s -o /dev/null -w "%{http_code}" -I "$url")
    if [ "$STATUS" == "000" ]; then
        STATUS=$(curl -k -s -o /dev/null -w "%{http_code}" "$url")
    fi
    echo "$STATUS - $url"
done
