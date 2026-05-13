import dash
from dash import dcc, html
import plotly.graph_objects as go
import pandas as pd
import numpy as np
from datetime import datetime
from sqlalchemy import create_engine
from sklearn.linear_model import LinearRegression
from dash.dependencies import Input, Output

# Create an SQLAlchemy engine for MySQL
db_connection_str = 'mysql+mysqlconnector://root:@localhost:3306/db'  # Update with your DB info
db_engine = create_engine(db_connection_str)

# Fetch data from the 'livraisons' table
query = "SELECT Date_creation, Montant FROM livraisons"
df = pd.read_sql(query, db_engine)

# Format and sort the data
df['Date_creation'] = pd.to_datetime(df['Date_creation'])
df = df.sort_values('Date_creation')
current_date = datetime.now()

# Split data
past_data = df[df['Date_creation'] <= current_date]
future_dates = pd.date_range(start=current_date, periods=5, freq='D')

# Train regression model
X = np.array(range(len(past_data))).reshape(-1, 1)
y = past_data['Montant'].values
model = LinearRegression()
model.fit(X, y)
future_X = np.array(range(len(past_data), len(past_data) + len(future_dates))).reshape(-1, 1)
predicted_values = model.predict(future_X)

# Combine predictions
predicted_df = pd.DataFrame({
    'Date_creation': future_dates,
    'Montant': predicted_values
})

# Combine past and predicted data
full_df = pd.concat([past_data[['Date_creation', 'Montant']], predicted_df[['Date_creation', 'Montant']]])

# Create Dash app
app = dash.Dash(__name__)
app.title = "Delivery Forecast"

# Plot
fig = go.Figure()
fig.add_trace(go.Scatter(
    x=past_data['Date_creation'], y=past_data['Montant'],
    mode='lines+markers', name='Past Deliveries', marker=dict(color='skyblue'),
    hovertemplate='Date: %{x}<br>Montant: %{y:.2f} DT'
))
fig.add_trace(go.Scatter(
    x=predicted_df['Date_creation'], y=predicted_df['Montant'],
    mode='lines+markers', name='Predicted Deliveries', marker=dict(color='salmon'),
    hovertemplate='Date: %{x}<br>Prediction: %{y:.2f} DT'
))
fig.update_layout(
    title="📦 Evolution of Delivery Amounts",
    xaxis_title="Date",
    yaxis_title="Amount (Dinar)",
    template='plotly_white',
    plot_bgcolor='#ffffff',
    paper_bgcolor='#ffffff',
    font=dict(family="Verdana", size=14, color='black')
)

# Layout
app.layout = html.Div(style={'backgroundColor': '#f9f9f9', 'padding': '40px'}, children=[

    html.H1(
        children="📈 Delivery Forecast",
        style={'textAlign': 'center', 'color': '#0077cc', 'marginBottom': '30px'}
    ),

    # Graph
    dcc.Graph(id='delivery-graph', figure=fig),

    # Buttons
    html.Div(style={'textAlign': 'center', 'marginTop': '20px'}, children=[
        html.Button(
            "💾 Download Graph",
            id="download-button",
            n_clicks=0,
            style={
                'backgroundColor': '#ff4d4d',
                'color': 'white',
                'border': 'none',
                'padding': '10px 20px',
                'fontSize': '16px',
                'borderRadius': '5px',
                'cursor': 'pointer',
                'marginRight': '10px'
            }
        ),
        html.Button(
            "❌ Exit (close tab manually)",
            id="quit-button",
            n_clicks=0,
            style={
                'backgroundColor': '#555',
                'color': 'white',
                'border': 'none',
                'padding': '10px 20px',
                'fontSize': '16px',
                'borderRadius': '5px',
                'cursor': 'not-allowed'
            }
        )
    ]),

    # Dummy output for download callback
    html.Div(id='dummy-output', style={'display': 'none'})
])

# Clientside callback for downloading graph
app.clientside_callback(
    """
    function(n_clicks) {
        if (n_clicks > 0) {
            var graphDiv = document.getElementById('delivery-graph');
            Plotly.toImage(graphDiv, {format: 'png', height: 600, width: 1000})
                .then(function(dataUrl) {
                    var a = document.createElement('a');
                    a.href = dataUrl;
                    a.download = 'delivery_forecast.png';
                    document.body.appendChild(a);
                    a.click();
                    document.body.removeChild(a);
                });
        }
        return '';
    }
    """,
    Output('dummy-output', 'children'),
    Input('download-button', 'n_clicks')
)

# Run app
if __name__ == '__main__':
    app.run(debug=True)
