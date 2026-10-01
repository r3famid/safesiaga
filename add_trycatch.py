import os
import re

with open('index.php', 'r', encoding='utf-8') as f:
    html = f.read()

# Add try-catch and log to openHistoryModal
func_start = html.find('function openHistoryModal(key) {')
if func_start != -1:
    old_func = """function openHistoryModal(key) {
  const data = historyDatabase[key];"""
    new_func = """function openHistoryModal(key) {
  try {
    testLog('openHistoryModal called with key: ' + key);
    const data = historyDatabase[key];"""
    
    html = html.replace(old_func, new_func)
    
    end_func = html.find('document.body.style.overflow = \'hidden\';\n}', func_start)
    if end_func != -1:
        old_end = "document.body.style.overflow = 'hidden';\n}"
        new_end = "document.body.style.overflow = 'hidden';\n  } catch (e) { testLog('ERROR in openHistoryModal: ' + e.message + ' ' + e.stack); }\n}"
        html = html.replace(old_end, new_end)
        
    with open('index.php', 'w', encoding='utf-8') as f:
        f.write(html)
    print("try-catch added.")
else:
    print("function not found.")
