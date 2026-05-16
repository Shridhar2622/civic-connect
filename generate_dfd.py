import urllib.request
import urllib.parse

graph0 = """
digraph G {
    rankdir=LR;
    dpi=300;
    node [shape=box, style=filled, fillcolor="#bae6fd", fontname="Arial", penwidth=2, color="#0284c7"];
    Citizen [label="Citizen"];
    Worker [label="Worker"];
    Admin [label="Admin"];
    
    node [shape=circle, style=filled, fillcolor="#bbf7d0", fontname="Arial", penwidth=2, color="#16a34a"];
    System [label="Civic-Connect\\nSystem\\n(0.0)"];
    
    Citizen -> System [label=" Complaint Details\\nCredentials", fontname="Arial", fontsize=10];
    System -> Citizen [label=" Status Updates\\nDashboard Info", fontname="Arial", fontsize=10];
    
    Admin -> System [label=" Assignments\\nVerifications", fontname="Arial", fontsize=10];
    System -> Admin [label=" Unverified Complaints\\nSystem Analytics", fontname="Arial", fontsize=10];
    
    System -> Worker [label=" Assigned Tasks\\nNotifications", fontname="Arial", fontsize=10];
    Worker -> System [label=" Status Updates\\nWork Proof", fontname="Arial", fontsize=10];
}
"""

graph1 = """
digraph G {
    rankdir=LR;
    dpi=300;
    node [shape=box, style=filled, fillcolor="#bae6fd", fontname="Arial", penwidth=2, color="#0284c7"];
    Citizen [label="Citizen"];
    Worker [label="Worker"];
    Admin [label="Admin"];
    
    node [shape=none, fontname="Arial", margin=0];
    DB [label=<<table border="0" cellborder="1" cellspacing="0" cellpadding="8"><tr><td bgcolor="#fef08a" color="#ca8a04"><b>D1</b></td><td bgcolor="#fef08a" color="#ca8a04"><b>MongoDB Database</b></td></tr></table>>];

    node [shape=ellipse, style=filled, fillcolor="#bbf7d0", fontname="Arial", penwidth=2, color="#16a34a"];
    Auth [label="1.0\\nAuthenticate\\nUser"];
    Report [label="2.0\\nReport\\nComplaint"];
    Manage [label="3.0\\nManage &\\nAssign"];
    Update [label="4.0\\nUpdate\\nStatus"];
    
    Citizen -> Auth [label=" Login/Register", fontname="Arial", fontsize=10];
    Auth -> DB [label=" Verify/Store\\nUser", fontname="Arial", fontsize=10];
    
    Citizen -> Report [label=" Issue Details", fontname="Arial", fontsize=10];
    Report -> DB [label=" Store Complaint", fontname="Arial", fontsize=10];
    
    Admin -> Manage [label=" Assign Worker", fontname="Arial", fontsize=10];
    DB -> Manage [label=" Pending\\nComplaints", fontname="Arial", fontsize=10];
    Manage -> DB [label=" Update Worker ID", fontname="Arial", fontsize=10];
    
    Worker -> Update [label=" Task Status", fontname="Arial", fontsize=10];
    DB -> Update [label=" Assigned\\nComplaints", fontname="Arial", fontsize=10];
    Update -> DB [label=" Update Progress", fontname="Arial", fontsize=10];
}
"""

url0 = "https://quickchart.io/graphviz?graph=" + urllib.parse.quote(graph0)
url1 = "https://quickchart.io/graphviz?graph=" + urllib.parse.quote(graph1)

urllib.request.urlretrieve(url0, "dfd_level0.png")
urllib.request.urlretrieve(url1, "dfd_level1.png")
print("Downloaded DFDs successfully.")
