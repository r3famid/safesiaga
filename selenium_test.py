from selenium import webdriver
from selenium.webdriver.common.by import By
from selenium.webdriver.support.ui import WebDriverWait
from selenium.webdriver.support import expected_conditions as EC
import time

options = webdriver.ChromeOptions()
options.add_argument('--headless')
options.set_capability('goog:loggingPrefs', {'browser': 'ALL'})

driver = webdriver.Chrome(options=options)
try:
    driver.get("http://localhost/safesiaga/")
    time.sleep(2)
    
    # Print initial logs
    for log in driver.get_log('browser'):
        print(f"INITIAL LOG: {log}")
    
    # Find button for Aceh
    btn = driver.find_element(By.CSS_SELECTOR, "button[onclick*=\"openHistoryModal('aceh')\"]")
    print(f"Button found! Tag: {btn.tag_name}, Displayed: {btn.is_displayed()}")
    
    # Click it!
    btn.click()
    print("Button clicked!")
    time.sleep(2)
    
    # Print logs after click
    for log in driver.get_log('browser'):
        print(f"CLICK LOG: {log}")

except Exception as e:
    print(f"ERROR: {e}")
finally:
    driver.quit()
