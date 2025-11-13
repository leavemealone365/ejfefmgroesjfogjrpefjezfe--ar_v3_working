<?php
/**
 * Debug script to understand what's happening with IP 163.5.160.83
 */

// Load the ISP lists
require_once __DIR__ . '/includes/filtering.php';

echo "╔════════════════════════════════════════════════════════════════╗\n";
echo "║              DEBUG: IP 163.5.160.83 ANALYSIS                  ║\n";
echo "╚════════════════════════════════════════════════════════════════╝\n\n";

// Get info for the IP from your screenshots
$test_ip = '163.5.160.83';
echo "🔍 Analyzing IP: $test_ip\n\n";

// Query the API
$ipinfo = getIpInfo($test_ip);

echo "📊 API RESPONSE:\n";
echo "─────────────────────────────────────────────────────────────────\n";
echo "• AS (Organization): " . ($ipinfo['as'] ?? 'N/A') . "\n";
echo "• ISP: " . ($ipinfo['isp'] ?? 'N/A') . "\n";
echo "• ORG: " . ($ipinfo['org'] ?? 'N/A') . "\n";
echo "• Country: " . ($ipinfo['country'] ?? 'Unknown') . " (" . ($ipinfo['countryCode'] ?? 'XX') . ")\n";
echo "• City: " . ($ipinfo['city'] ?? 'Unknown') . "\n";
echo "\n";

// Load ISP lists
$isp_lists = loadIspLists();

echo "📚 FRENCH ISP LIST:\n";
echo "─────────────────────────────────────────────────────────────────\n";
if (isset($isp_lists['FR'])) {
    echo "• Total French ISPs: " . count($isp_lists['FR']) . "\n";
    echo "• ISPs (normalized to lowercase):\n";
    foreach ($isp_lists['FR'] as $isp) {
        echo "  - $isp\n";
    }
} else {
    echo "⚠️  No French ISP list found!\n";
}
echo "\n";

// Now check if this IP would pass
$org = $ipinfo['as'] ?? 'N/A';
$isp = $ipinfo['isp'] ?? 'N/A';
$country_code = 'FR';

echo "🔬 ISP MATCHING ANALYSIS:\n";
echo "─────────────────────────────────────────────────────────────────\n";
echo "• Visitor ORG (from AS): '$org'\n";
echo "• Visitor ORG (lowercase): '" . strtolower($org) . "'\n";
echo "• Visitor ISP: '$isp'\n";
echo "• Visitor ISP (lowercase): '" . strtolower($isp) . "'\n";
echo "\n";

// Check each allowed ISP
echo "🧪 Checking each allowed ISP:\n";
$org_lower = strtolower($org);
$isp_lower = strtolower($isp);

if (isset($isp_lists['FR'])) {
    $matches_found = [];
    foreach ($isp_lists['FR'] as $allowed_isp) {
        $in_org = strpos($org_lower, $allowed_isp) !== false;
        $in_isp = strpos($isp_lower, $allowed_isp) !== false;
        
        if ($in_org || $in_isp) {
            $matches_found[] = $allowed_isp;
            echo "  ✅ Match: '$allowed_isp' found in " . ($in_org ? "ORG" : "ISP") . "\n";
        }
    }
    
    if (empty($matches_found)) {
        echo "  ❌ NO MATCHES FOUND!\n";
        echo "\n";
        echo "  💡 The visitor's ISP/ORG does not contain any of the allowed ISP names.\n";
        echo "     This is why isIspAllowedForCountry() returns false.\n";
    } else {
        echo "  ✅ Total matches: " . count($matches_found) . "\n";
    }
}

echo "\n";
echo "🎯 CONCLUSION:\n";
echo "─────────────────────────────────────────────────────────────────\n";
if (isset($isp_lists['FR']) && isIspAllowedForCountry($country_code, $org, $isp, $isp_lists)) {
    echo "✅ This IP WOULD BE ALLOWED\n";
} else {
    echo "❌ This IP WOULD BE REJECTED with reason: ISP_NOT_ALLOWED\n";
    echo "\n";
    echo "📝 WHY?\n";
    echo "   The IP is from: " . ($ipinfo['org'] ?? $ipinfo['isp'] ?? 'Unknown') . "\n";
    echo "   This organization/ISP name does not match any of the\n";
    echo "   allowed French ISPs in the list.\n";
    echo "\n";
    echo "   To allow this IP, you would need to add an ISP name that\n";
    echo "   matches this organization to your fai_europeens.json file.\n";
}
